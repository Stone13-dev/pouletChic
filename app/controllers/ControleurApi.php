<?php
require_once __DIR__ . '/../../config/base_de_donnees.php';
require_once __DIR__ . '/../models/ModeleProduit.php';
require_once __DIR__ . '/../models/ModeleCommande.php';
require_once __DIR__ . '/../models/ModeleUtilisateur.php';
require_once __DIR__ . '/../models/ModelePromo.php';

class ControleurApi
{
    private function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function body(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }

    // ── Panier ────────────────────────────────────────────────
    public function panier(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $b = $this->body();
        $action = $b['action'] ?? ($_POST['action'] ?? '');

        switch ($action) {
            case 'ajouter':
                $id  = (int)($b['id_produit'] ?? 0);
                $qte = max(1,(int)($b['quantite'] ?? 1));
                if (!$id) $this->json(['erreur'=>'id_produit requis'], 400);
                try {
                    $p = (new ModeleProduit())->obtenirParId($id);
                } catch (Exception $e) { $p = null; }
                if (!$p) $this->json(['erreur'=>'Produit introuvable'], 404);
                $article = [
                    'id_produit'    => $id,
                    'nom'           => $p['nom'],
                    'icone'         => $p['icone'],
                    'prix'          => (int)$p['prix'],
                    'quantite'      => $qte,
                    'cuisson'       => $b['cuisson'] ?? '',
                    'decoupe'       => $b['decoupe'] ?? '',
                    'accompagnement'=> $b['accompagnement'] ?? '',
                    'sauce'         => $b['sauce'] ?? '',
                    'note'          => $b['note'] ?? '',
                ];
                // Chercher si déjà dans le panier
                $panier = &$_SESSION['panier'];
                $trouve = false;
                foreach ($panier as &$item) {
                    if ($item['id_produit'] === $id && $item['cuisson'] === $article['cuisson']) {
                        $item['quantite'] += $qte; $trouve = true; break;
                    }
                }
                if (!$trouve) $panier[] = $article;
                $_SESSION['panier_count'] = array_sum(array_column($panier, 'quantite'));
                $this->json(['succes'=>true, 'total_quantite'=>$_SESSION['panier_count']]);

            case 'modifier':
                $idx = (int)($b['index'] ?? -1);
                $qte = (int)($b['quantite'] ?? 0);
                if (isset($_SESSION['panier'][$idx])) {
                    if ($qte <= 0) unset($_SESSION['panier'][$idx]);
                    else $_SESSION['panier'][$idx]['quantite'] = $qte;
                    $_SESSION['panier'] = array_values($_SESSION['panier']);
                }
                $_SESSION['panier_count'] = array_sum(array_column($_SESSION['panier']??[], 'quantite'));
                $this->json(['succes'=>true,'total_quantite'=>$_SESSION['panier_count']]);

            case 'vider':
                $_SESSION['panier'] = []; $_SESSION['panier_count'] = 0;
                $this->json(['succes'=>true]);

            case 'lire':
                $this->json(['panier'=>$_SESSION['panier']??[],'total_quantite'=>$_SESSION['panier_count']??0]);

            default:
                $this->json(['erreur'=>'Action inconnue'], 400);
        }
    }

    // ── Commande ──────────────────────────────────────────────
    public function commande(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $b = $this->body();
        if (($b['action'] ?? '') !== 'confirmer') $this->json(['erreur'=>'Action invalide'],400);

        $panier = $_SESSION['panier'] ?? [];
        if (empty($panier)) $this->json(['erreur'=>'Panier vide'],400);

        $id_client = (int)($_SESSION['utilisateur']['id'] ?? 1);
        $total     = array_sum(array_map(fn($i)=>$i['prix']*$i['quantite'], $panier));
        $frais     = ($b['mode'] ?? '') === 'livraison' ? (int)($b['frais_livraison'] ?? 1000) : 0;
        $total    += $frais;

        // Vérifier code promo
        $montant_promo = 0;
        if (!empty($b['code_promo'])) {
            try {
                $promo = (new ModelePromo())->valider($b['code_promo']);
                if ($promo) {
                    $montant_promo = $promo['type_reduction'] === 'pourcentage'
                        ? (int)round($total * $promo['reduction'] / 100)
                        : (int)$promo['reduction'];
                    $total = max(0, $total - $montant_promo);
                }
            } catch (Exception $e) {}
        }

        try {
            $mc = new ModeleCommande();
            $id_cmd = $mc->creer($id_client, $total, $b['mode']??'livraison',
                $b['paiement']??'especes', $b['adresse']??'', (int)($b['numero_table']??0));
            if (!$id_cmd) $this->json(['erreur'=>'Erreur création commande'],500);

            // Récupérer la référence de la commande
            $cmd = $mc->obtenirParId($id_cmd);
            $reference = $cmd['reference'];

            // Insérer lignes_commande
            $bdd = BaseDeDonnees::getInstance();
            foreach ($panier as $item) {
                $req = $bdd->prepare(
                    'INSERT INTO lignes_commande (id_commande, id_produit, quantite, prix_unitaire, cuisson, decoupe, accompagnement, sauce, note)
                     VALUES (:cmd, :prod, :qte, :px, :cu, :dec, :ac, :sa, :no)'
                );
                $req->execute([
                    ':cmd'=>$id_cmd, ':prod'=>$item['id_produit'], ':qte'=>$item['quantite'],
                    ':px'=>$item['prix'], ':cu'=>$item['cuisson']??'', ':dec'=>$item['decoupe']??'',
                    ':ac'=>$item['accompagnement']??'', ':sa'=>$item['sauce']??'', ':no'=>$item['note']??''
                ]);
            }

            // Paiement
            $paiement = $this->traiterPaiement(
                $b['paiement'] ?? 'especes',
                $b['telephone'] ?? '',
                $total,
                $reference,
                $id_cmd
            );

            // Points fidélité
            (new ModeleUtilisateur())->ajouterPoints($id_client, (int)floor($total/100));

            // Si client non connecté, garder en session pour création de compte
            if (empty($_SESSION['utilisateur'])) {
                $_SESSION['commande_guest'] = [
                    'reference' => $reference,
                    'telephone' => $b['telephone'] ?? '',
                ];
            }

            // Vider panier
            $_SESSION['panier'] = []; $_SESSION['panier_count'] = 0;

            $this->json([
                'succes'        => true,
                'id_commande'   => $reference,
                'montant_total' => $total,
                'paiement'      => $paiement,
            ]);
        } catch (Exception $e) {
            error_log('[API commande] '.$e->getMessage());
            $this->json(['erreur'=>'Erreur serveur'],500);
        }
    }

    private function traiterPaiement(string $methode, string $telephone, int $montant, string $reference, int $id_cmd): array
    {
        require_once __DIR__ . '/../services/ServicePaiement.php';
        $service = new ServicePaiement();

        $resultat = $service->initierPaiement($methode, $telephone, $montant, $reference);

        // Enregistrer la transaction dans la base
        $bdd = BaseDeDonnees::getInstance();
        $req = $bdd->prepare(
            'INSERT INTO paiements (id_commande, methode, montant, statut, reference_tx, date_paiement)
             VALUES (:id, :m, :mt, :s, :ref, NOW())'
        );
        $req->execute([
            ':id'   => $id_cmd,
            ':m'    => $methode,
            ':mt'   => $montant,
            ':s'    => $resultat['succes'] ? 'en_attente' : 'echoue',
            ':ref'  => $resultat['reference'] ?? null,
        ]);

        return $resultat;
    }

    // ── Produit (toggle disponibilité) ────────────────────────
    public function produit(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $b = $this->body();
        if (($b['action'] ?? '') === 'basculer') {
            $ok = (new ModeleProduit())->basculerDisponibilite((int)$b['id'], (bool)$b['disponible']);
            $this->json(['succes'=>$ok]);
        }
        $this->json(['erreur'=>'Action inconnue'],400);
    }

    // ── Code promo ────────────────────────────────────────────
    public function promo(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $b = $this->body();
        $code = strtoupper(trim($b['code'] ?? ''));
        if (!$code) $this->json(['valide'=>false,'message'=>'Code vide']);
        try {
            $p = (new ModelePromo())->valider($code);
            if ($p) $this->json(['valide'=>true,'reduction'=>$p['reduction'],'type'=>$p['type_reduction'],'message'=>'Code promo appliqué !']);
            else $this->json(['valide'=>false,'message'=>'Code invalide ou expiré.']);
        } catch (Exception $e) {
            $this->json(['valide'=>false,'message'=>'Service indisponible.']);
        }
    }

    // ── Changement de statut (admin) ──────────────────────────
    public function statut(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $b = $this->body();
        try {
            $ok = (new ModeleCommande())->changerStatut((int)$b['id'], $b['statut']??'');
            $this->json(['succes'=>$ok]);
        } catch (Exception $e) {
            $this->json(['erreur'=>'Erreur'],500);
        }
    }

    // ── Webhook MTN MoMo ──────────────────────────────────────
    public function callbackMTN(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        error_log('[Webhook MTN] ' . json_encode($input));

        // Format MTN : { "referenceId": "...", "status": "SUCCESSFUL" }
        $refId = $input['referenceId'] ?? '';
        $statut = match ($input['status'] ?? '') {
            'SUCCESSFUL' => 'reussi',
            'FAILED'     => 'echoue',
            default      => 'en_attente',
        };

        if ($refId && $statut !== 'en_attente') {
            $bdd = BaseDeDonnees::getInstance();
            $req = $bdd->prepare("UPDATE paiements SET statut = :s WHERE reference_tx LIKE CONCAT('%', :r)");
            $req->execute([':s' => $statut, ':r' => $refId]);
        }

        http_response_code(200);
        echo json_encode(['received' => true]);
    }

    // ── Webhook Moov Money ────────────────────────────────────
    public function callbackMoov(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        error_log('[Webhook Moov] ' . json_encode($input));

        $transactionId = $input['transaction_id'] ?? $input['reference'] ?? '';
        $statut = match ($input['status'] ?? '') {
            'SUCCESS', 'completed' => 'reussi',
            'FAILED', 'failed'     => 'echoue',
            default                => 'en_attente',
        };

        if ($transactionId && $statut !== 'en_attente') {
            $bdd = BaseDeDonnees::getInstance();
            $req = $bdd->prepare("UPDATE paiements SET statut = :s WHERE reference_tx = :r");
            $req->execute([':s' => $statut, ':r' => $transactionId]);
        }

        http_response_code(200);
        echo json_encode(['received' => true]);
    }

    // ── Callback KkiaPay ──────────────────────────────────────
    public function callbackKkiaPay(): void
    {
        // KkiaPay redirige le navigateur ici avec GET params
        $ref = trim($_GET['ref'] ?? '');
        $transactionId = trim($_GET['transaction_id'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $amount = (int)($_GET['amount'] ?? 0);

        error_log('[Callback KkiaPay] ref=' . $ref . ' tx=' . $transactionId . ' status=' . $status);

        if ($ref && $transactionId && $status === 'success') {
            try {
                $bdd = BaseDeDonnees::getInstance();
                // Marquer le paiement comme réussi
                $req = $bdd->prepare(
                    "UPDATE paiements SET statut = 'reussi', reference_tx = :tx, date_paiement = NOW()
                      WHERE id_commande = (SELECT id FROM commandes WHERE reference = :ref LIMIT 1)"
                );
                $req->execute([':tx' => $transactionId, ':ref' => $ref]);
            } catch (Exception $e) {
                error_log('[Callback KkiaPay] Erreur : ' . $e->getMessage());
            }
        }

        // Rediriger vers la confirmation
        header('Location: ' . BASE_URL . '/confirmation?cmd=' . urlencode($ref) . '&pay=kkiapay');
        exit;
    }
}
