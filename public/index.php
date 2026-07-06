<?php
declare(strict_types=1);

define('RACINE',      dirname(__DIR__));
define('CORE',        RACINE . '/core');
define('CONTROLEURS', RACINE . '/app/controllers');
define('MODELES',     RACINE . '/app/models');
define('SERVICES',    RACINE . '/app/services');
define('VUES',        RACINE . '/app/views');
define('CONFIG',      RACINE . '/config');

(function () {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $base   = rtrim(dirname($script), '/\\');
    define('BASE_URL', $base);
})();

spl_autoload_register(function (string $classe): void {
    foreach ([CORE, CONTROLEURS, MODELES, SERVICES, CONFIG] as $dir) {
        $f = $dir . '/' . $classe . '.php';
        if (file_exists($f)) { require_once $f; return; }
    }
});

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>isset($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
    session_start();
}

$urlBrute = $_SERVER['REQUEST_URI'] ?? '/';
$urlBrute = preg_replace('#^/Pouletchic(?:/public)?#', '', $urlBrute);
$url      = strtok(trim($urlBrute, '/'), '?') ?: 'accueil';

require_once CORE . '/Routeur.php';
$routeur = new Routeur();

// Auth
$routeur->ajouterRoute('setup_mdp',   'ControleurSetup', 'executer');
$routeur->ajouterRoute('connexion',    'ControleurAuth',  'connexion');
$routeur->ajouterRoute('deconnexion',  'ControleurAuth',  'deconnexion');
$routeur->ajouterRoute('inscription',  'ControleurAuth',  'inscription');

// Client
$routeur->ajouterRoute('accueil',          'ControleurClient', 'accueil');
$routeur->ajouterRoute('grillades',        'ControleurClient', 'grillades');
$routeur->ajouterRoute('commande',         'ControleurClient', 'commande');
$routeur->ajouterRoute('livraison',        'ControleurClient', 'commande');
$routeur->ajouterRoute('contact',          'ControleurClient', 'contact');
$routeur->ajouterRoute('suivi',            'ControleurClient', 'suivi');
$routeur->ajouterRoute('mon-compte',       'ControleurClient', 'monCompte');
$routeur->ajouterRoute('mes-commandes',    'ControleurClient', 'mesCommandes');
$routeur->ajouterRoute('avis',             'ControleurClient', 'avis');
$routeur->ajouterRoute('confirmation',     'ControleurClient', 'confirmation');

// Admin
$routeur->ajouterRoute('admin/dashboard',    'ControleurAdmin', 'tableau_de_bord');
$routeur->ajouterRoute('admin/produits',     'ControleurAdmin', 'produits');
$routeur->ajouterRoute('admin/commandes',    'ControleurAdmin', 'commandes');
$routeur->ajouterRoute('admin/utilisateurs', 'ControleurAdmin', 'utilisateurs');
$routeur->ajouterRoute('admin/livraisons',   'ControleurAdmin', 'livraisons');
$routeur->ajouterRoute('admin/promos',       'ControleurAdmin', 'promos');
$routeur->ajouterRoute('admin/avis',         'ControleurAdmin', 'avis');
$routeur->ajouterRoute('admin/rapports',     'ControleurAdmin', 'rapports');
$routeur->ajouterRoute('admin/fidelite',     'ControleurAdmin', 'fidelite');

// Livreur
$routeur->ajouterRoute('livreur/mes-livraisons', 'ControleurLivreur', 'mesLivraisons');
$routeur->ajouterRoute('livreur/accepter',        'ControleurLivreur', 'accepter');
$routeur->ajouterRoute('livreur/confirmer',        'ControleurLivreur', 'confirmer');

// API AJAX
$routeur->ajouterRoute('api/panier',   'ControleurApi', 'panier');
$routeur->ajouterRoute('api/commande', 'ControleurApi', 'commande');
$routeur->ajouterRoute('api/produit',  'ControleurApi', 'produit');
$routeur->ajouterRoute('api/promo',    'ControleurApi', 'promo');
$routeur->ajouterRoute('api/statut',   'ControleurApi', 'statut');

// Webhooks paiement
$routeur->ajouterRoute('api/paiement/mtn/callback',    'ControleurApi', 'callbackMTN');
$routeur->ajouterRoute('api/paiement/moov/callback',   'ControleurApi', 'callbackMoov');
$routeur->ajouterRoute('api/paiement/kkiapay/callback','ControleurApi', 'callbackKkiaPay');

$routeur->gererRequete($url);
