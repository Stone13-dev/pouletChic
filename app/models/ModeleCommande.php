<?php
require_once __DIR__ . '/ModeleBase.php';

class ModeleCommande extends ModeleBase
{
    public function obtenirToutes(string $statut = '', string $reference = '', int $id_client = 0): array
    {
        $sql = 'SELECT c.id, c.reference, c.montant_total, c.statut,
                       c.mode_recuperation, c.date_commande, c.methode_paiement,
                       c.adresse_livraison,
                       u.nom AS nom_client, u.telephone AS tel_client
                  FROM commandes c
             LEFT JOIN utilisateurs u ON u.id = c.id_client';
        $conds = []; $params = [];
        if ($statut !== '') { $conds[] = 'c.statut = :statut'; $params[':statut'] = $statut; }
        if ($reference !== '') { $conds[] = 'c.reference LIKE :ref'; $params[':ref'] = '%'.$reference.'%'; }
        if ($id_client > 0) { $conds[] = 'c.id_client = :idc'; $params[':idc'] = $id_client; }
        if ($conds) $sql .= ' WHERE '.implode(' AND ', $conds);
        $sql .= ' ORDER BY c.date_commande DESC';
        $req = $this->bdd->prepare($sql);
        $req->execute($params);
        return $req->fetchAll();
    }

    public function obtenirParId(int $id): array|false
    {
        $req = $this->bdd->prepare(
            'SELECT c.*, u.nom AS nom_client, u.telephone
               FROM commandes c
          LEFT JOIN utilisateurs u ON u.id = c.id_client
              WHERE c.id = :id LIMIT 1'
        );
        $req->execute([':id' => $id]);
        return $req->fetch();
    }

    public function obtenirParClient(int $id_client): array
    {
        $req = $this->bdd->prepare(
            'SELECT c.id, c.reference, c.montant_total, c.statut,
                    c.mode_recuperation, c.date_commande, c.methode_paiement
               FROM commandes c
              WHERE c.id_client = :ic
           ORDER BY c.date_commande DESC'
        );
        $req->execute([':ic' => $id_client]);
        return $req->fetchAll();
    }

    public function obtenirLignes(int $id_commande): array
    {
        $req = $this->bdd->prepare(
            'SELECT lc.quantite, lc.cuisson, lc.decoupe, lc.accompagnement, lc.sauce, lc.note,
                    p.nom AS nom_produit, p.prix, p.icone
               FROM lignes_commande lc
          LEFT JOIN produits p ON p.id = lc.id_produit
              WHERE lc.id_commande = :id'
        );
        $req->execute([':id' => $id_commande]);
        return $req->fetchAll();
    }

    public function creer(int $id_client, int $montant_total, string $mode_recuperation,
        string $methode_paiement, string $adresse_livraison = '', int $numero_table = 0): int|false
    {
        $reference = 'CMD-'.strtoupper(bin2hex(random_bytes(4)));
        $req = $this->bdd->prepare(
            'INSERT INTO commandes
             (reference, id_client, montant_total, statut, mode_recuperation,
              methode_paiement, adresse_livraison, numero_table, date_commande)
             VALUES (:ref,:ic,:mt,:st,:mode,:pay,:adr,:tbl,NOW())'
        );
        $ok = $req->execute([
            ':ref'=>$reference, ':ic'=>$id_client, ':mt'=>$montant_total,
            ':st'=>'en_attente', ':mode'=>$mode_recuperation,
            ':pay'=>$methode_paiement, ':adr'=>$adresse_livraison, ':tbl'=>$numero_table
        ]);
        return $ok ? (int)$this->bdd->lastInsertId() : false;
    }

    public function supprimer(int $id): bool
    {
        $req = $this->bdd->prepare('DELETE FROM commandes WHERE id = :id');
        return $req->execute([':id' => $id]);
    }

    public function changerStatut(int $id, string $statut): bool
    {
        $ok = ['en_attente','en_preparation','pret','en_livraison','livre','annule'];
        if (!in_array($statut, $ok, true)) return false;
        $req = $this->bdd->prepare('UPDATE commandes SET statut = :s WHERE id = :id');
        return $req->execute([':s'=>$statut,':id'=>$id]);
    }

    public function obtenirParLivreur(int $id_livreur): array
    {
        $req = $this->bdd->prepare(
            'SELECT c.id, c.reference, c.montant_total, c.statut,
                    c.mode_recuperation, c.methode_paiement,
                    c.adresse_livraison, c.date_commande,
                    u.nom AS nom_client, u.telephone AS tel_client
               FROM commandes c
          LEFT JOIN utilisateurs u ON u.id = c.id_client
              WHERE c.id_livreur = :il
           ORDER BY CASE c.statut
                      WHEN "en_livraison" THEN 0
                      WHEN "pret" THEN 1
                      WHEN "en_preparation" THEN 2
                      WHEN "en_attente" THEN 3
                      ELSE 4
                    END, c.date_commande DESC'
        );
        $req->execute([':il' => $id_livreur]);
        return $req->fetchAll();
    }

    public function reassignerClient(string $reference, int $id_client): bool
    {
        $req = $this->bdd->prepare('UPDATE commandes SET id_client = :ic WHERE reference = :ref');
        return $req->execute([':ic' => $id_client, ':ref' => $reference]);
    }

    public function assignerLivreur(int $id_commande, int $id_livreur): bool
    {
        $req = $this->bdd->prepare('UPDATE commandes SET id_livreur = :l WHERE id = :id');
        return $req->execute([':l'=>$id_livreur,':id'=>$id_commande]);
    }

    public function obtenirKpis(): array
    {
        $req = $this->bdd->prepare(
            "SELECT COALESCE(SUM(montant_total),0) AS chiffre_affaires,
                    COUNT(*) AS nb_commandes,
                    COALESCE(ROUND(AVG(montant_total)),0) AS panier_moyen,
                    COUNT(DISTINCT id_client) AS nb_clients
               FROM commandes WHERE statut != 'annule'"
        );
        $req->execute();
        return $req->fetch();
    }

    public function kpisDuJour(): array
    {
        $req = $this->bdd->prepare(
            "SELECT COALESCE(SUM(montant_total),0) AS ca_jour,
                    COUNT(*) AS nb_jour
               FROM commandes WHERE DATE(date_commande)=CURDATE() AND statut!='annule'"
        );
        $req->execute();
        return $req->fetch();
    }

    public function obtenirRepartitionPaiements(): array
    {
        $req = $this->bdd->prepare(
            "SELECT methode_paiement,
                    COUNT(*) AS nombre,
                    ROUND(COUNT(*)*100.0/(SELECT COUNT(*) FROM commandes WHERE statut!='annule')) AS pourcentage
               FROM commandes WHERE statut!='annule' GROUP BY methode_paiement"
        );
        $req->execute();
        return $req->fetchAll();
    }

    public function statsParJour(int $jours = 30): array
    {
        $req = $this->bdd->prepare(
            "SELECT DATE(date_commande) AS jour, COUNT(*) AS nb, SUM(montant_total) AS ca
               FROM commandes WHERE date_commande >= DATE_SUB(NOW(), INTERVAL :j DAY) AND statut!='annule'
           GROUP BY jour ORDER BY jour"
        );
        $req->bindValue(':j', $jours, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }

    public function heuresFortesActivite(): array
    {
        $req = $this->bdd->prepare(
            "SELECT HOUR(date_commande) AS heure, COUNT(*) AS nb
               FROM commandes WHERE statut!='annule'
           GROUP BY heure ORDER BY nb DESC LIMIT 5"
        );
        $req->execute();
        return $req->fetchAll();
    }
}
