<?php
require_once __DIR__ . '/../../config/base_de_donnees.php';
require_once __DIR__ . '/../models/ModeleProduit.php';
require_once __DIR__ . '/../models/ModeleCommande.php';
require_once __DIR__ . '/../models/ModeleUtilisateur.php';
require_once __DIR__ . '/../models/ModeleAvis.php';
require_once __DIR__ . '/../models/ModelePromo.php';
require_once __DIR__ . '/../models/ModeleZoneLivraison.php';

class ControleurAdmin
{
    private ModeleProduit      $modeleProduit;
    private ModeleCommande     $modeleCommande;
    private ModeleUtilisateur  $modeleUser;
    private ModeleAvis         $modeleAvis;
    private ModelePromo        $modelePromo;
    private ModeleZoneLivraison $modeleZone;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->modeleProduit  = new ModeleProduit();
        $this->modeleCommande = new ModeleCommande();
        $this->modeleUser     = new ModeleUtilisateur();
        $this->modeleAvis     = new ModeleAvis();
        $this->modelePromo    = new ModelePromo();
        $this->modeleZone     = new ModeleZoneLivraison();
    }

    private function requireAdmin(): void
    {
        if (empty($_SESSION['utilisateur']) || !in_array($_SESSION['utilisateur']['role'], ['admin','gerant'])) {
            header('Location: '.BASE_URL.'/connexion'); exit;
        }
    }

    // ── Dashboard ──────────────────────────────────────────────
    public function tableau_de_bord(): void
    {
        $this->requireAdmin();
        $titre_page = 'Dashboard — Poulet Chic Admin';
        $page_courante = 'dashboard';
        try {
            $kpis                  = $this->modeleCommande->obtenirKpis();
            $kpis_jour             = $this->modeleCommande->kpisDuJour();
            $repartition_paiements = $this->modeleCommande->obtenirRepartitionPaiements();
            $produits              = $this->modeleProduit->obtenirTousLesProduits();
            $plus_vendus           = $this->modeleProduit->plusVendus(5);
            $stats_jours           = $this->modeleCommande->statsParJour(30);
            $heures_fortes         = $this->modeleCommande->heuresFortesActivite();
            $commandes_recentes    = array_slice($this->modeleCommande->obtenirToutes(), 0, 5);
        } catch (Exception $e) {
            error_log('[Admin] '.$e->getMessage());
            $kpis=['chiffre_affaires'=>0,'nb_commandes'=>0,'panier_moyen'=>0,'nb_clients'=>0];
            $kpis_jour=['ca_jour'=>0,'nb_jour'=>0];
            $repartition_paiements=[]; $produits=$this->produitsStatiques();
            $plus_vendus=[]; $stats_jours=[]; $heures_fortes=[]; $commandes_recentes=[];
        }
        require_once __DIR__ . '/../views/admin/tableau_de_bord.php';
    }

    // ── Produits ───────────────────────────────────────────────
    public function produits(): void
    {
        $this->requireAdmin();
        $titre_page = 'Gestion des produits — Poulet Chic Admin';
        $page_courante = 'produits';
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'supprimer') {
                $this->modeleProduit->supprimer((int)$_POST['id']);
                $message = 'Produit supprimé.';
            } elseif ($action === 'basculer') {
                $this->modeleProduit->basculerDisponibilite((int)$_POST['id'], $_POST['disponible']==='1');
                header('Content-Type: application/json');
                echo json_encode(['succes'=>true]); exit;
            } elseif ($action === 'ajouter') {
                $this->modeleProduit->creer(
                    trim($_POST['nom']??''), trim($_POST['categorie']??''),
                    (int)($_POST['prix']??0), trim($_POST['icone']??'🍗'),
                    trim($_POST['description']??''), trim($_POST['photo_url']??'')
                );
                $message = 'Produit ajouté.';
            } elseif ($action === 'modifier') {
                $this->modeleProduit->modifier(
                    (int)$_POST['id'], trim($_POST['nom']??''), trim($_POST['categorie']??''),
                    (int)($_POST['prix']??0), trim($_POST['icone']??'🍗'),
                    trim($_POST['description']??''), trim($_POST['photo_url']??'')
                );
                $message = 'Produit modifié.';
            }
        }
        try { $produits = $this->modeleProduit->obtenirTousLesProduits(); }
        catch (Exception $e) { $produits = $this->produitsStatiques(); }
        require_once __DIR__ . '/../views/admin/produits.php';
    }

    // ── Commandes ──────────────────────────────────────────────
    public function commandes(): void
    {
        $this->requireAdmin();
        $titre_page = 'Gestion des commandes — Poulet Chic Admin';
        $page_courante = 'commandes';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'supprimer') {
                $this->modeleCommande->supprimer((int)$_POST['id']);
            } elseif ($action === 'changer_statut') {
                $this->modeleCommande->changerStatut((int)$_POST['id'], $_POST['statut']??'');
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    header('Content-Type: application/json');
                    echo json_encode(['succes'=>true]); exit;
                }
            } elseif ($action === 'assigner_livreur') {
                $this->modeleCommande->assignerLivreur((int)$_POST['id'], (int)$_POST['id_livreur']);
            }
            header('Location: '.BASE_URL.'/admin/commandes'); exit;
        }

        $filtre_statut    = filter_input(INPUT_GET,'statut',FILTER_SANITIZE_SPECIAL_CHARS)??'';
        $filtre_reference = filter_input(INPUT_GET,'reference',FILTER_SANITIZE_SPECIAL_CHARS)??'';
        try {
            $commandes = $this->modeleCommande->obtenirToutes($filtre_statut,$filtre_reference);
            $livreurs  = $this->modeleUser->obtenirLivreurs();
        } catch (Exception $e) { $commandes=[]; $livreurs=[]; }
        require_once __DIR__ . '/../views/admin/commandes.php';
    }

    // ── Utilisateurs ───────────────────────────────────────────
    public function utilisateurs(): void
    {
        $this->requireAdmin();
        $titre_page = 'Gestion des utilisateurs — Poulet Chic Admin';
        $page_courante = 'utilisateurs';
        $message = '';
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $action = $_POST['action']??'';
            if ($action==='supprimer') {
                $this->modeleUser->supprimer((int)$_POST['id']);
                $message = 'Utilisateur supprimé.';
            } elseif ($action==='modifier_livreur') {
                $id = (int)($_POST['id']??0);
                $nom     = trim($_POST['nom']??'');
                $prenom  = trim($_POST['prenom']??'');
                $email   = trim($_POST['email']??'');
                $tel     = preg_replace('/[^0-9]/', '', trim($_POST['telephone']??''));
                $mdp     = $_POST['mot_de_passe']??'';
                if ($id && $nom && $prenom && $email && $tel) {
                    if (!preg_match('/^(01\d{8}|\+?22901\d{8})$/', $tel)) {
                        $message = '❌ Le téléphone doit être au format béninois (01 XX XX XX XX).';
                    } else {
                        $ok = $this->modeleUser->modifier($id, $nom, $prenom, $email, $tel, $mdp);
                        $message = $ok ? '✅ Livreur modifié avec succès.' : '❌ Erreur lors de la modification.';
                    }
                } else {
                    $message = '❌ Champs requis manquants.';
                }
                header('Location: '.BASE_URL.'/admin/utilisateurs?role=livreur&msg='.urlencode($message)); exit;
            } elseif ($action==='ajouter_livreur') {
                $nom     = trim($_POST['nom']??'');
                $prenom  = trim($_POST['prenom']??'');
                $email   = trim($_POST['email']??'');
                $tel     = preg_replace('/[^0-9]/', '', trim($_POST['telephone']??''));
                $mdp     = $_POST['mot_de_passe']??'';
                if ($nom && $prenom && $email && $mdp && $tel) {
                    if (!preg_match('/^(01\d{8}|\+?22901\d{8})$/', $tel)) {
                        $message = '❌ Le téléphone doit être au format béninois (01 XX XX XX XX).';
                    } else {
                        $id = $this->modeleUser->creer($nom, $prenom, $email, $mdp, $tel, 'livreur');
                        $message = $id ? '✅ Livreur ajouté avec succès.' : '❌ Cet email est déjà utilisé.';
                    }
                } else {
                    $message = '❌ Tous les champs sont requis.';
                }
            }
            if (str_starts_with($action, 'ajouter')) {
                header('Location: '.BASE_URL.'/admin/utilisateurs?role=livreur&msg='.urlencode($message)); exit;
            }
            header('Location: '.BASE_URL.'/admin/utilisateurs'); exit;
        }
        $filtre_role   = filter_input(INPUT_GET,'role',FILTER_SANITIZE_SPECIAL_CHARS)??'';
        $filtre_statut = filter_input(INPUT_GET,'statut',FILTER_SANITIZE_SPECIAL_CHARS)??'';
        $message       = filter_input(INPUT_GET,'msg',FILTER_SANITIZE_SPECIAL_CHARS)??'';
        try {
            $utilisateurs  = $this->modeleUser->obtenirTous($filtre_role,$filtre_statut);
            $clients_fideles = $this->modeleUser->clientsFideles(5);
        } catch (Exception $e) { $utilisateurs=[]; $clients_fideles=[]; }
        require_once __DIR__ . '/../views/admin/utilisateurs.php';
    }

    // ── Livraisons ─────────────────────────────────────────────
    public function livraisons(): void
    {
        $this->requireAdmin();
        $titre_page = 'Gestion des livraisons — Poulet Chic Admin';
        $page_courante = 'livraisons';
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $action = $_POST['action']??'';
            if ($action==='ajouter_zone') {
                $this->modeleZone->creer(trim($_POST['nom']??''), (int)($_POST['frais']??0), (int)($_POST['delai_min']??30));
            } elseif ($action==='modifier_zone') {
                $this->modeleZone->modifier((int)$_POST['id'],trim($_POST['nom']??''),(int)$_POST['frais'],(int)$_POST['delai_min']);
            } elseif ($action==='supprimer_zone') {
                $this->modeleZone->supprimer((int)$_POST['id']);
            }
            header('Location: '.BASE_URL.'/admin/livraisons'); exit;
        }
        try {
            $zones    = $this->modeleZone->obtenirToutes();
            $livreurs = $this->modeleUser->obtenirLivreurs();
            $cmd_livraison = $this->modeleCommande->obtenirToutes('en_livraison');
        } catch (Exception $e) { $zones=[]; $livreurs=[]; $cmd_livraison=[]; }
        require_once __DIR__ . '/../views/admin/livraisons.php';
    }

    // ── Codes promo ────────────────────────────────────────────
    public function promos(): void
    {
        $this->requireAdmin();
        $titre_page = 'Codes Promo — Poulet Chic Admin';
        $page_courante = 'promos';
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $action = $_POST['action']??'';
            if ($action==='creer') {
                $this->modelePromo->creer(
                    trim($_POST['code']??''), (int)($_POST['reduction']??0),
                    $_POST['type']??'pourcentage',
                    !empty($_POST['expiration']) ? $_POST['expiration'] : null,
                    !empty($_POST['max']) ? (int)$_POST['max'] : null
                );
            } elseif ($action==='basculer') {
                $this->modelePromo->basculer((int)$_POST['id'], $_POST['actif']==='1');
            } elseif ($action==='supprimer') {
                $this->modelePromo->supprimer((int)$_POST['id']);
            }
            header('Location: '.BASE_URL.'/admin/promos'); exit;
        }
        try { $promos = $this->modelePromo->obtenirTous(); }
        catch (Exception $e) { $promos = []; }
        require_once __DIR__ . '/../views/admin/promos.php';
    }

    // ── Avis ───────────────────────────────────────────────────
    public function avis(): void
    {
        $this->requireAdmin();
        $titre_page = 'Avis clients — Poulet Chic Admin';
        $page_courante = 'avis';
        if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='repondre') {
            $this->modeleAvis->repondre((int)$_POST['id'], trim($_POST['reponse']??''));
            header('Location: '.BASE_URL.'/admin/avis'); exit;
        }
        try { $avis = $this->modeleAvis->obtenirTous(); }
        catch (Exception $e) { $avis = []; }
        require_once __DIR__ . '/../views/admin/avis.php';
    }

    // ── Rapports ───────────────────────────────────────────────
    public function rapports(): void
    {
        $this->requireAdmin();
        $titre_page = 'Rapports — Poulet Chic Admin';
        $page_courante = 'rapports';
        try {
            $stats_jours    = $this->modeleCommande->statsParJour(30);
            $stats_semaine  = $this->modeleCommande->statsParJour(7);
            $plus_vendus    = $this->modeleProduit->plusVendus(10);
            $heures_fortes  = $this->modeleCommande->heuresFortesActivite();
            $kpis           = $this->modeleCommande->obtenirKpis();
        } catch (Exception $e) {
            $stats_jours=[]; $stats_semaine=[]; $plus_vendus=[]; $heures_fortes=[]; $kpis=[];
        }
        require_once __DIR__ . '/../views/admin/rapports.php';
    }

    // ── Fidélité ───────────────────────────────────────────────
    public function fidelite(): void
    {
        $this->requireAdmin();
        $titre_page = 'Programme fidélité — Poulet Chic Admin';
        $page_courante = 'fidelite';
        try { $clients = $this->modeleUser->clientsFideles(20); }
        catch (Exception $e) { $clients = []; }
        require_once __DIR__ . '/../views/admin/fidelite.php';
    }

    private function produitsStatiques(): array
    {
        return [
            ['id'=>1,'icone'=>'🍗','nom'=>'Poulet braisé entier','categorie'=>'Poulet','prix'=>5000,'disponible'=>1,'description'=>'','photo_url'=>''],
            ['id'=>2,'icone'=>'🍗','nom'=>'Demi poulet braisé',  'categorie'=>'Poulet','prix'=>2500,'disponible'=>1,'description'=>'','photo_url'=>''],
        ];
    }
}
