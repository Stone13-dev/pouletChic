<?php
require_once __DIR__ . '/ModeleBase.php';

class ModeleAvis extends ModeleBase
{
    public function obtenirTous(int $id_produit = 0): array
    {
        $sql = 'SELECT a.id, a.note, a.commentaire, a.reponse_admin, a.date_avis,
                       u.nom AS nom_client, p.nom AS nom_produit
                  FROM avis a
             LEFT JOIN utilisateurs u ON u.id = a.id_client
             LEFT JOIN produits p ON p.id = a.id_produit';
        $params = [];
        if ($id_produit > 0) {
            $sql .= ' WHERE a.id_produit = :id_produit';
            $params[':id_produit'] = $id_produit;
        }
        $sql .= ' ORDER BY a.date_avis DESC';
        $req = $this->bdd->prepare($sql);
        $req->execute($params);
        return $req->fetchAll();
    }

    public function creer(int $id_client, int $id_produit, int $note, string $commentaire): bool
    {
        $req = $this->bdd->prepare(
            'INSERT INTO avis (id_client, id_produit, note, commentaire, date_avis)
             VALUES (:ic, :ip, :note, :com, NOW())'
        );
        return $req->execute([':ic'=>$id_client,':ip'=>$id_produit,':note'=>$note,':com'=>$commentaire]);
    }

    public function repondre(int $id, string $reponse): bool
    {
        $req = $this->bdd->prepare('UPDATE avis SET reponse_admin = :rep WHERE id = :id');
        return $req->execute([':rep'=>$reponse,':id'=>$id]);
    }

    public function moyenneParProduit(int $id_produit): float
    {
        $req = $this->bdd->prepare('SELECT AVG(note) AS moy FROM avis WHERE id_produit = :ip');
        $req->execute([':ip'=>$id_produit]);
        return (float)($req->fetchColumn() ?? 0);
    }
}
