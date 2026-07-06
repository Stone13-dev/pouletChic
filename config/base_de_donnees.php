<?php
// config/base_de_donnees.php
// Connexion PDO unique, partagée par tous les modèles via getInstance()

class BaseDeDonnees
{
    private string $hote       = 'localhost';
    private string $nom_bdd    = 'poulet_chic_db';
    private string $utilisateur = 'root';
    private string $mot_de_passe = '';
    private static ?PDO $instance = null;

    /**
     * Retourne l'unique instance PDO (singleton).
     * Lance une exception loguée sans exposer les détails en production.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $cfg = new self();
            $dsn = 'mysql:host=' . $cfg->hote
                 . ';dbname='   . $cfg->nom_bdd
                 . ';charset=utf8mb4';
            try {
                self::$instance = new PDO($dsn, $cfg->utilisateur, $cfg->mot_de_passe, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // En production : on logue sans exposer le message
                error_log('[PouletChic][BDD] ' . $e->getMessage());
                http_response_code(500);
                die('Erreur de connexion à la base de données. Veuillez réessayer.');
            }
        }
        return self::$instance;
    }

    // Empêche l'instanciation et le clonage directs
    private function __construct() {}
    private function __clone() {}
}
