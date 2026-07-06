<?php
require_once __DIR__ . '/ModeleBase.php';

class ModelePromo extends ModeleBase
{
    public function obtenirTous(): array
    {
        $req = $this->bdd->prepare(
            'SELECT * FROM codes_promo ORDER BY date_creation DESC'
        );
        $req->execute();
        return $req->fetchAll();
    }

    public function valider(string $code): array|false
    {
        $req = $this->bdd->prepare(
            "SELECT * FROM codes_promo
              WHERE code = :code AND actif = 1
                AND (date_expiration IS NULL OR date_expiration >= CURDATE())
                AND (utilisations_max IS NULL OR utilisations_actuelles < utilisations_max)"
        );
        $req->execute([':code' => strtoupper($code)]);
        return $req->fetch();
    }

    public function creer(string $code, int $reduction, string $type, ?string $expiration, ?int $max): bool
    {
        $req = $this->bdd->prepare(
            'INSERT INTO codes_promo (code, reduction, type_reduction, date_expiration, utilisations_max, actif, date_creation)
             VALUES (:c, :r, :t, :e, :m, 1, NOW())'
        );
        return $req->execute([':c'=>strtoupper($code),':r'=>$reduction,':t'=>$type,':e'=>$expiration,':m'=>$max]);
    }

    public function basculer(int $id, bool $actif): bool
    {
        $req = $this->bdd->prepare('UPDATE codes_promo SET actif = :a WHERE id = :id');
        return $req->execute([':a'=>$actif?1:0,':id'=>$id]);
    }

    public function supprimer(int $id): bool
    {
        $req = $this->bdd->prepare('DELETE FROM codes_promo WHERE id = :id');
        return $req->execute([':id'=>$id]);
    }
}
