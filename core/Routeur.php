<?php
// core/Routeur.php

class Routeur
{
    private array $routes = [];

    /**
     * Enregistre une route.
     * @param string $url            Chemin relatif (ex: 'admin/commandes')
     * @param string $controleur     Nom de la classe contrôleur
     * @param string $action         Nom de la méthode à appeler
     */
    public function ajouterRoute(string $url, string $controleur, string $action): void
    {
        $this->routes[$url] = [
            'controleur' => $controleur,
            'action'     => $action,
        ];
    }

    /**
     * Traite la requête entrante et dispatche vers le bon contrôleur/action.
     */
    public function gererRequete(string $url): void
    {
        $url = trim($url, '/');

        // Page d'accueil = menu client
        if ($url === '') {
            $url = 'accueil';
        }

        if (array_key_exists($url, $this->routes)) {
            $route         = $this->routes[$url];
            $nomControleur = $route['controleur'];
            $nomAction     = $route['action'];

            $cheminControleur = __DIR__ . '/../app/controllers/' . $nomControleur . '.php';
            if (!file_exists($cheminControleur)) {
                $this->erreur404();
                return;
            }
            require_once $cheminControleur;

            if (!class_exists($nomControleur)) {
                $this->erreur404();
                return;
            }
            $objet = new $nomControleur();

            if (!method_exists($objet, $nomAction)) {
                $this->erreur404();
                return;
            }
            $objet->$nomAction();
        } else {
            $this->erreur404();
        }
    }

    /** Affiche la page 404 */
    private function erreur404(): void
    {
        http_response_code(404);
        require_once __DIR__ . '/../app/views/includes/erreur_404.php';
    }
}
