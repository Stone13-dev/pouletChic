<?php
require_once __DIR__ . '/../../config/base_de_donnees.php';
require_once __DIR__ . '/../models/ModeleProduit.php';
require_once __DIR__ . '/../models/ModeleCommande.php';
require_once __DIR__ . '/../models/ModeleUtilisateur.php';
require_once __DIR__ . '/../models/ModeleAvis.php';
require_once __DIR__ . '/../models/ModeleZoneLivraison.php';

class ControleurClient
{
    private ModeleProduit      $modeleProduit;
    private ModeleCommande     $modeleCommande;
    private ModeleUtilisateur  $modeleUser;
    private ModeleAvis         $modeleAvis;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->modeleProduit  = new ModeleProduit();
        $this->modeleCommande = new ModeleCommande();
        $this->modeleUser     = new ModeleUtilisateur();
        $this->modeleAvis     = new ModeleAvis();
    }

    // ── Accueil ────────────────────────────────────────────────
    public function accueil(): void
    {
        try {
            $produits_vedettes   = array_slice($this->modeleProduit->obtenirProduitsActifs(), 0, 4);
            $tous                = $this->modeleProduit->obtenirProduitsActifs();
            $produits_populaires = array_values(array_filter($tous, fn($p) => !in_array($p['categorie'], ['Accompagnement','Sauce'])));
            $produits_populaires = array_slice($produits_populaires, 0, 3);
            $avis_recents        = $this->modeleAvis->obtenirTous();
            $avis_recents        = array_slice($avis_recents, 0, 3);
        } catch (Exception $e) {
            error_log('[ControleurClient] '.$e->getMessage());
            $produits_vedettes   = $this->produitsStatiques();
            $produits_populaires = array_slice($this->produitsStatiques(), 0, 3);
            $avis_recents        = [];
        }
        $titre_page = 'Poulet Chic — Grillades fraîches livrées chez vous';
        require_once __DIR__ . '/../views/client/accueil.php';
    }

    // ── Catalogue ──────────────────────────────────────────────
    public function grillades(): void
    {
        try {
            $tous   = $this->modeleProduit->obtenirProduitsActifs();
            $avis   = $this->modeleAvis->obtenirTous();
        } catch (Exception $e) {
            $tous = $this->produitsStatiques(); $avis = [];
        }
        $produits_par_categorie = [];
        foreach ($tous as $p) $produits_par_categorie[$p['categorie']][] = $p;
        // Calcul note moyenne par produit
        $notes = [];
        foreach ($avis as $a) {
            $notes[$a['nom_produit']][] = $a['note'];
        }
        $titre_page = 'Nos Grillades — Poulet Chic';
        require_once __DIR__ . '/../views/client/grillades.php';
    }

    // ── Commande / Panier ──────────────────────────────────────
    public function commande(): void
    {
        try {
            $zones = (new ModeleZoneLivraison())->obtenirToutes();
        } catch (Exception $e) {
            $zones = $this->zonesStatiques();
        }
        // Adresses sauvegardées
        $adresses_sauvegardees = [];
        if (!empty($_SESSION['utilisateur'])) {
            try {
                $u = $this->modeleUser->obtenirParId((int)$_SESSION['utilisateur']['id']);
                $adresses_sauvegardees = json_decode($u['adresses_sauvegardees'] ?? '[]', true) ?: [];
            } catch (Exception $e) {}
        }
        $titre_page = 'Finaliser votre commande — Poulet Chic';
        $panier     = $_SESSION['panier'] ?? [];
        require_once __DIR__ . '/../views/client/commande.php';
    }

    // ── Suivi de commande ──────────────────────────────────────
    public function suivi(): void
    {
        if (empty($_SESSION['utilisateur'])) {
            header('Location: '.BASE_URL.'/connexion'); exit;
        }
        $commande = null;
        $lignes   = [];
        $ref = trim(filter_input(INPUT_GET, 'ref', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
        if ($ref) {
            try {
                $id_client = (int)$_SESSION['utilisateur']['id'];
                $toutes = $this->modeleCommande->obtenirToutes('', $ref, $id_client);
                if (!empty($toutes)) {
                    $commande = $this->modeleCommande->obtenirParId((int)$toutes[0]['id']);
                    $lignes   = $this->modeleCommande->obtenirLignes((int)$toutes[0]['id']);
                }
            } catch (Exception $e) {}
        }
        $titre_page = 'Suivi de commande — Poulet Chic';
        require_once __DIR__ . '/../views/client/suivi.php';
    }

    // ── Confirmation post-commande ─────────────────────────────
    public function confirmation(): void
    {
        $titre_page = 'Commande confirmée — Poulet Chic';
        $ref = filter_input(INPUT_GET, 'cmd', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
        $paiement_methode = filter_input(INPUT_GET, 'pay', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
        $paiement_message = '';
        $est_invite = empty($_SESSION['utilisateur']);
        $telephone_invite = $_SESSION['commande_guest']['telephone'] ?? '';
        if ($paiement_methode === 'mtn_momo') {
            $paiement_message = 'Vous allez recevoir une demande de paiement MTN MoMo sur votre téléphone.';
        } elseif ($paiement_methode === 'moov_money') {
            $paiement_message = 'Vous allez recevoir une demande de paiement Moov Money sur votre téléphone.';
        } elseif ($paiement_methode === 'kkiapay') {
            $paiement_message = 'Paiement Mobile Money effectué avec succès via KkiaPay.';
        } elseif ($paiement_methode === 'especes') {
            $paiement_message = 'Paiement à effectuer à la livraison / au retrait.';
        }
        require_once __DIR__ . '/../views/client/confirmation.php';
    }

    // ── Mon compte ─────────────────────────────────────────────
    public function monCompte(): void
    {
        if (empty($_SESSION['utilisateur'])) {
            header('Location: '.BASE_URL.'/connexion'); exit;
        }
        $utilisateur = null;
        try {
            $utilisateur = $this->modeleUser->obtenirParId((int)$_SESSION['utilisateur']['id']);
        } catch (Exception $e) {}
        $titre_page = 'Mon compte — Poulet Chic';
        require_once __DIR__ . '/../views/client/mon_compte.php';
    }

    // ── Historique commandes ───────────────────────────────────
    public function mesCommandes(): void
    {
        if (empty($_SESSION['utilisateur'])) {
            header('Location: '.BASE_URL.'/connexion'); exit;
        }
        $commandes = [];
        try {
            $commandes = $this->modeleCommande->obtenirParClient((int)$_SESSION['utilisateur']['id']);
        } catch (Exception $e) {}
        $titre_page = 'Mes commandes — Poulet Chic';
        require_once __DIR__ . '/../views/client/mes_commandes.php';
    }

    // ── Avis ───────────────────────────────────────────────────
    public function avis(): void
    {
        $succes = false; $erreur = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['utilisateur'])) {
            $id_produit  = (int)($_POST['id_produit'] ?? 0);
            $note        = max(1, min(5, (int)($_POST['note'] ?? 5)));
            $commentaire = trim($_POST['commentaire'] ?? '');
            if ($id_produit && $commentaire) {
                try {
                    $this->modeleAvis->creer((int)$_SESSION['utilisateur']['id'], $id_produit, $note, $commentaire);
                    $succes = true;
                } catch (Exception $e) { $erreur = 'Erreur lors de l\'envoi.'; }
            } else { $erreur = 'Veuillez remplir tous les champs.'; }
        }
        try {
            $avis    = $this->modeleAvis->obtenirTous();
            $produits= $this->modeleProduit->obtenirProduitsActifs();
        } catch (Exception $e) { $avis = []; $produits = []; }
        $titre_page = 'Avis clients — Poulet Chic';
        require_once __DIR__ . '/../views/client/avis.php';
    }

    // ── Contact ────────────────────────────────────────────────
    public function contact(): void
    {
        $titre_page = 'Nous Contacter — Poulet Chic';
        $succes = false; $erreurs = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom     = trim(filter_input(INPUT_POST, 'nom',     FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
            $email   = trim(filter_input(INPUT_POST, 'email',   FILTER_VALIDATE_EMAIL) ?? '');
            $sujet   = trim(filter_input(INPUT_POST, 'sujet',   FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
            $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
            if (!$nom)     $erreurs[] = 'Le nom est requis.';
            if (!$email)   $erreurs[] = 'Email invalide.';
            if (!$sujet)   $erreurs[] = 'Le sujet est requis.';
            if (!$message) $erreurs[] = 'Le message est requis.';
            if (!$erreurs) $succes = true;
        }
        require_once __DIR__ . '/../views/client/contact.php';
    }

    private function produitsStatiques(): array
    {
        return [
            ['id'=>1,'icone'=>'🍗','nom'=>'Poulet braisé entier','categorie'=>'Poulet','prix'=>5000,'disponible'=>1,'description'=>'Poulet entier grillé à la braise avec épices maison.','photo_url'=>'/Pouletchic/public/assets/images/pouletbraise.jpg'],
            ['id'=>2,'icone'=>'🍗','nom'=>'Demi poulet braisé',  'categorie'=>'Poulet','prix'=>2500,'disponible'=>1,'description'=>'Demi-poulet tendre et juteux, mariné 24h.','photo_url'=>'/Pouletchic/public/assets/images/demipoulet.jpg'],
            ['id'=>14,'icone'=>'🍗','nom'=>'Poulet frais',       'categorie'=>'Poulet','prix'=>5000,'disponible'=>1,'description'=>'Poulet frais, prêt à griller.','photo_url'=>'/Pouletchic/public/assets/images/pouletfrais.jpg'],
            ['id'=>3,'icone'=>'🐰','nom'=>'Lapin braisé',        'categorie'=>'Lapin', 'prix'=>4000,'disponible'=>1,'description'=>'Lapin grillé à la braise, spécialité de la maison.','photo_url'=>'/Pouletchic/public/assets/images/lapinbraise.jpg'],
            ['id'=>4,'icone'=>'🐰','nom'=>'Lapin frais',         'categorie'=>'Lapin', 'prix'=>5000,'disponible'=>1,'description'=>'Lapin frais, prêt à cuisiner.','photo_url'=>'/Pouletchic/public/assets/images/lapinfrais.jpg'],
            ['id'=>12,'icone'=>'🐦','nom'=>'Caille braisée',     'categorie'=>'Caille','prix'=>3500,'disponible'=>1,'description'=>'Caille entière grillée à la braise, tendre et savoureuse.','photo_url'=>'/Pouletchic/public/assets/images/caillebraise.jpg'],
            ['id'=>11,'icone'=>'🐦','nom'=>'Viande de caille fraiche','categorie'=>'Caille','prix'=>3000,'disponible'=>1,'description'=>'Viande de caille fraiche, prête à cuisiner.','photo_url'=>'/Pouletchic/public/assets/images/caillefraiche.jpg'],
            ['id'=>7,'icone'=>'🍌','nom'=>'Alloko Chic',         'categorie'=>'Accompagnement','prix'=>500,'disponible'=>1,'description'=>'Banane plantain frite, croustillante.','photo_url'=>'/Pouletchic/public/assets/images/aloco.jpg'],
            ['id'=>8,'icone'=>'🍟','nom'=>'Pomme Frite',         'categorie'=>'Accompagnement','prix'=>500,'disponible'=>1,'description'=>'Frites maison dorées à la perfection.','photo_url'=>'/Pouletchic/public/assets/images/frites.jpg'],
        ];
    }

    private function zonesStatiques(): array
    {
        return [
            ['id'=>1,'nom'=>'Centre Cotonou','frais'=>1000,'delai_min'=>30,'actif'=>1],
            ['id'=>2,'nom'=>'Fidjrossè / Cadjèhoun','frais'=>1500,'delai_min'=>40,'actif'=>1],
            ['id'=>3,'nom'=>'Calavi / Abomey-Calavi','frais'=>2000,'delai_min'=>55,'actif'=>1],
        ];
    }
}
