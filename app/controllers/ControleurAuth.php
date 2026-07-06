<?php
require_once __DIR__ . '/../../config/base_de_donnees.php';
require_once __DIR__ . '/../models/ModeleUtilisateur.php';

class ControleurAuth
{
    private ModeleUtilisateur $modeleUser;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->modeleUser = new ModeleUtilisateur();
    }

    public function connexion(): void
    {
        $erreur = '';
        $ref_commande = trim($_GET['ref'] ?? '');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $mdp   = $_POST['mot_de_passe'] ?? '';
            $ref_commande = trim($_POST['ref_commande'] ?? '');
            try {
                $u = $this->modeleUser->authentifier($email, $mdp);
                if ($u) {
                    $_SESSION['utilisateur'] = $u;
                    $_SESSION['panier']       = $_SESSION['panier'] ?? [];
                    $_SESSION['panier_count'] = array_sum(array_column($_SESSION['panier'], 'quantite'));
                    if ($ref_commande) {
                        require_once __DIR__ . '/../models/ModeleCommande.php';
                        (new ModeleCommande())->reassingerClient($ref_commande, $u['id']);
                        unset($_SESSION['commande_guest']);
                        header('Location: '.BASE_URL.'/suivi?ref='.urlencode($ref_commande)); exit;
                    }
                    if (in_array($u['role'], ['admin','gerant'])) {
                        header('Location: '.BASE_URL.'/admin/dashboard'); exit;
                    }
                    if ($u['role'] === 'livreur') {
                        header('Location: '.BASE_URL.'/livreur/mes-livraisons'); exit;
                    }
                    header('Location: '.BASE_URL.'/accueil'); exit;
                }
                $erreur = 'Email ou mot de passe incorrect.';
            } catch (Exception $e) {
                $erreur = 'Service temporairement indisponible.';
            }
        }
        $titre_page = 'Connexion — Poulet Chic';
        require_once __DIR__ . '/../views/client/connexion.php';
    }

    public function inscription(): void
    {
        $erreur = '';
        $succes = false;
        $ref_commande = trim($_GET['ref'] ?? '');
        $tel_prefill  = trim($_GET['tel'] ?? '');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom   = trim($_POST['nom']   ?? '');
            $prenom= trim($_POST['prenom']?? '');
            $email = trim($_POST['email'] ?? '');
            $mdp   = $_POST['mot_de_passe'] ?? '';
            $mdp2  = $_POST['mot_de_passe2']?? '';
            $tel   = preg_replace('/\s+/', '', trim($_POST['telephone']?? ''));
            $ref_commande = trim($_POST['ref_commande'] ?? '');
            if (empty($nom)||empty($prenom)||empty($email)||empty($tel)) { $erreur = 'Tous les champs sont requis.'; }
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $erreur = 'Email invalide.'; }
            elseif (!preg_match('/^01\d{8}$/', $tel)) { $erreur = 'Le téléphone doit être au format béninois (01 XX XX XX XX).'; }
            elseif (strlen($mdp) < 6) { $erreur = 'Mot de passe trop court (6 caractères minimum).'; }
            elseif ($mdp !== $mdp2) { $erreur = 'Les mots de passe ne correspondent pas.'; }
            else {
                try {
                    $id = $this->modeleUser->inscrire($nom, $prenom, $email, $mdp, $tel);
                    if ($id) {
                        $u = $this->modeleUser->obtenirParId($id);
                        $_SESSION['utilisateur'] = $u;
                        $_SESSION['panier'] = [];
                        $_SESSION['panier_count'] = 0;
                        // Lier la commande guest au nouveau compte
                        if ($ref_commande) {
                            require_once __DIR__ . '/../models/ModeleCommande.php';
                            (new ModeleCommande())->reassingerClient($ref_commande, $id);
                            unset($_SESSION['commande_guest']);
                            header('Location: '.BASE_URL.'/suivi?ref='.urlencode($ref_commande)); exit;
                        }
                        header('Location: '.BASE_URL.'/accueil'); exit;
                    }
                    $erreur = 'Cette adresse email est déjà utilisée.';
                } catch (Exception $e) {
                    $erreur = 'Erreur lors de l\'inscription.';
                }
            }
        }
        $titre_page = 'Créer un compte — Poulet Chic';
        require_once __DIR__ . '/../views/client/inscription.php';
    }

    public function deconnexion(): void
    {
        session_destroy();
        header('Location: '.BASE_URL.'/accueil'); exit;
    }
}
