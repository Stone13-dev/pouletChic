<?php
require_once __DIR__ . '/ModeleBase.php';

class ModeleProduit extends ModeleBase
{
    public function obtenirProduitsActifs(): array
    {
        $req = $this->bdd->prepare(
            'SELECT id, nom, categorie, prix, disponible, icone, description, photo_url
               FROM produits WHERE disponible = 1 ORDER BY categorie, nom'
        );
        $req->execute();
        return $req->fetchAll();
    }

    public function obtenirTousLesProduits(): array
    {
        $req = $this->bdd->prepare(
            'SELECT id, nom, categorie, prix, disponible, icone, description, photo_url
               FROM produits ORDER BY categorie, nom'
        );
        $req->execute();
        return $req->fetchAll();
    }

    public function obtenirParId(int $id): array|false
    {
        $req = $this->bdd->prepare(
            'SELECT id, nom, categorie, prix, disponible, icone, description, photo_url
               FROM produits WHERE id = :id LIMIT 1'
        );
        $req->execute([':id' => $id]);
        return $req->fetch();
    }

    public function creer(string $nom, string $categorie, int $prix, string $icone = '🍗', string $description = '', string $photo_url = ''): bool
    {
        $req = $this->bdd->prepare(
            'INSERT INTO produits (nom, categorie, prix, disponible, icone, description, photo_url)
             VALUES (:nom, :cat, :prix, 1, :icone, :desc, :photo)'
        );
        return $req->execute([
            ':nom'=>$nom, ':cat'=>$categorie, ':prix'=>$prix,
            ':icone'=>$icone, ':desc'=>$description, ':photo'=>$photo_url
        ]);
    }

    public function modifier(int $id, string $nom, string $categorie, int $prix, string $icone, string $description, string $photo_url): bool
    {
        $req = $this->bdd->prepare(
            'UPDATE produits SET nom=:nom, categorie=:cat, prix=:prix, icone=:icone, description=:desc, photo_url=:photo WHERE id=:id'
        );
        return $req->execute([
            ':nom'=>$nom, ':cat'=>$categorie, ':prix'=>$prix,
            ':icone'=>$icone, ':desc'=>$description, ':photo'=>$photo_url, ':id'=>$id
        ]);
    }

    public function supprimer(int $id): bool
    {
        $req = $this->bdd->prepare('DELETE FROM produits WHERE id = :id');
        return $req->execute([':id' => $id]);
    }

    public function basculerDisponibilite(int $id, bool $disponible): bool
    {
        $req = $this->bdd->prepare('UPDATE produits SET disponible = :dispo WHERE id = :id');
        return $req->execute([':dispo' => $disponible ? 1 : 0, ':id' => $id]);
    }

    public function plusVendus(int $limite = 5): array
    {
        $req = $this->bdd->prepare(
            'SELECT p.id, p.nom, p.icone, p.categorie, SUM(lc.quantite) AS total_vendu
               FROM lignes_commande lc
               JOIN produits p ON p.id = lc.id_produit
               JOIN commandes c ON c.id = lc.id_commande
              WHERE c.statut != "annule"
           GROUP BY p.id ORDER BY total_vendu DESC LIMIT :lim'
        );
        $req->bindValue(':lim', $limite, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }
}
