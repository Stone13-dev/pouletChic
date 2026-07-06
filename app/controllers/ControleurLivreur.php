<?php
require_once __DIR__ . '/../../config/base_de_donnees.php';
require_once __DIR__ . '/../models/ModeleCommande.php';
require_once __DIR__ . '/../models/ModeleProduit.php';

class ControleurLivreur
{
    private ModeleCommande $modeleCommande;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->modeleCommande = new ModeleCommande();
    }

    private function requireLivreur(): void
    {
        if (empty($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'livreur') {
            header('Location: ' . BASE_URL . '/connexion'); exit;
        }
    }

    public function mesLivraisons(): void
    {
        $this->requireLivreur();
        $titre_page = 'Mes livraisons — Poulet Chic';
        $page_active = 'livraisons';
        $livreur = $_SESSION['utilisateur'];

        try {
            $commandes = $this->modeleCommande->obtenirParLivreur((int)$livreur['id']);
            foreach ($commandes as &$c) {
                $c['lignes'] = $this->modeleCommande->obtenirLignes((int)$c['id']);
            }
            unset($c);
        } catch (Exception $e) {
            $commandes = [];
        }

        require_once __DIR__ . '/../views/livreur/mes_livraisons.php';
    }

    public function accepter(): void
    {
        $this->requireLivreur();
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $cmd = $this->modeleCommande->obtenirParId($id);
            if ($cmd && (int)$cmd['id_livreur'] === (int)$_SESSION['utilisateur']['id'] && $cmd['statut'] === 'pret') {
                $this->modeleCommande->changerStatut($id, 'en_livraison');
            }
        }
        header('Location: ' . BASE_URL . '/livreur/mes-livraisons'); exit;
    }

    public function confirmer(): void
    {
        $this->requireLivreur();
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $cmd = $this->modeleCommande->obtenirParId($id);
            if ($cmd && (int)$cmd['id_livreur'] === (int)$_SESSION['utilisateur']['id'] && $cmd['statut'] === 'en_livraison') {
                $this->modeleCommande->changerStatut($id, 'livre');
            }
        }
        header('Location: ' . BASE_URL . '/livreur/mes-livraisons'); exit;
    }
}
