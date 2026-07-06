<?php
require_once __DIR__ . '/ModeleBase.php';

class ModeleZoneLivraison extends ModeleBase
{
    public function obtenirToutes(): array
    {
        $req = $this->bdd->prepare('SELECT * FROM zones_livraison ORDER BY nom');
        $req->execute();
        return $req->fetchAll();
    }

    public function creer(string $nom, int $frais, int $delai_min): bool
    {
        $req = $this->bdd->prepare(
            'INSERT INTO zones_livraison (nom, frais, delai_min, actif) VALUES (:n, :f, :d, 1)'
        );
        return $req->execute([':n'=>$nom,':f'=>$frais,':d'=>$delai_min]);
    }

    public function modifier(int $id, string $nom, int $frais, int $delai_min): bool
    {
        $req = $this->bdd->prepare(
            'UPDATE zones_livraison SET nom=:n, frais=:f, delai_min=:d WHERE id=:id'
        );
        return $req->execute([':n'=>$nom,':f'=>$frais,':d'=>$delai_min,':id'=>$id]);
    }

    public function supprimer(int $id): bool
    {
        $req = $this->bdd->prepare('DELETE FROM zones_livraison WHERE id=:id');
        return $req->execute([':id'=>$id]);
    }
}
