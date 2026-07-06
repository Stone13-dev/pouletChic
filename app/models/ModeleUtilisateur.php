<?php
require_once __DIR__ . '/ModeleBase.php';

class ModeleUtilisateur extends ModeleBase
{
    public function obtenirTous(string $role = '', string $statut = ''): array
    {
        $sql = 'SELECT id, nom, prenom, role, email, telephone, derniere_connexion, statut_compte, points_fidelite, date_inscription
                  FROM utilisateurs';
        $conds = []; $params = [];
        if ($role !== '') { $conds[] = 'role = :role'; $params[':role'] = $role; }
        if ($statut !== '') { $conds[] = 'statut_compte = :statut'; $params[':statut'] = $statut; }
        if ($conds) $sql .= ' WHERE '.implode(' AND ', $conds);
        $sql .= ' ORDER BY nom';
        $req = $this->bdd->prepare($sql);
        $req->execute($params);
        return $req->fetchAll();
    }

    public function obtenirParId(int $id): array|false
    {
        $req = $this->bdd->prepare(
            'SELECT id, nom, prenom, role, email, telephone, derniere_connexion, statut_compte, points_fidelite, adresses_sauvegardees
               FROM utilisateurs WHERE id = :id LIMIT 1'
        );
        $req->execute([':id' => $id]);
        return $req->fetch();
    }

    public function modifier(int $id, string $nom, string $prenom, string $email, string $telephone, string $mot_de_passe = ''): bool
    {
        if ($mot_de_passe !== '') {
            $req = $this->bdd->prepare(
                'UPDATE utilisateurs SET nom=:n, prenom=:p, email=:e, telephone=:t, mot_de_passe=:m WHERE id=:id'
            );
            return $req->execute([
                ':n'=>$nom, ':p'=>$prenom, ':e'=>$email, ':t'=>$telephone,
                ':m'=>password_hash($mot_de_passe, PASSWORD_BCRYPT), ':id'=>$id
            ]);
        }
        $req = $this->bdd->prepare(
            'UPDATE utilisateurs SET nom=:n, prenom=:p, email=:e, telephone=:t WHERE id=:id'
        );
        return $req->execute([':n'=>$nom, ':p'=>$prenom, ':e'=>$email, ':t'=>$telephone, ':id'=>$id]);
    }

    public function supprimer(int $id): bool
    {
        $req = $this->bdd->prepare('DELETE FROM utilisateurs WHERE id = :id');
        return $req->execute([':id' => $id]);
    }

    public function authentifier(string $email, string $mot_de_passe): array|false
    {
        $req = $this->bdd->prepare(
            'SELECT id, nom, prenom, role, email, mot_de_passe, statut_compte, points_fidelite
               FROM utilisateurs WHERE email = :email AND statut_compte = :s LIMIT 1'
        );
        $req->execute([':email' => $email, ':s' => 'actif']);
        $u = $req->fetch();
        if ($u && password_verify($mot_de_passe, $u['mot_de_passe'])) {
            $this->bdd->prepare('UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = :id')
                ->execute([':id' => $u['id']]);
            unset($u['mot_de_passe']);
            return $u;
        }
        return false;
    }

    public function inscrire(string $nom, string $prenom, string $email, string $mot_de_passe, string $telephone = ''): int|false
    {
        // Vérif doublon
        $req = $this->bdd->prepare('SELECT id FROM utilisateurs WHERE email = :e LIMIT 1');
        $req->execute([':e' => $email]);
        if ($req->fetch()) return false;

        $req = $this->bdd->prepare(
            'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, role, statut_compte, points_fidelite, date_inscription)
             VALUES (:n, :p, :e, :m, :t, "client", "actif", 0, NOW())'
        );
        $ok = $req->execute([
            ':n'=>$nom, ':p'=>$prenom, ':e'=>$email,
            ':m'=>password_hash($mot_de_passe, PASSWORD_BCRYPT), ':t'=>$telephone
        ]);
        return $ok ? (int)$this->bdd->lastInsertId() : false;
    }

    public function creer(string $nom, string $prenom, string $email, string $mot_de_passe, string $telephone, string $role): int|false
    {
        $req = $this->bdd->prepare('SELECT id FROM utilisateurs WHERE email = :e LIMIT 1');
        $req->execute([':e' => $email]);
        if ($req->fetch()) return false;

        $req = $this->bdd->prepare(
            'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, role, statut_compte, points_fidelite, date_inscription)
             VALUES (:n, :p, :e, :m, :t, :r, "actif", 0, NOW())'
        );
        $ok = $req->execute([
            ':n'=>$nom, ':p'=>$prenom, ':e'=>$email,
            ':m'=>password_hash($mot_de_passe, PASSWORD_BCRYPT),
            ':t'=>$telephone, ':r'=>$role
        ]);
        return $ok ? (int)$this->bdd->lastInsertId() : false;
    }

    public function sauvegarderAdresse(int $id, string $adresse): bool
    {
        $req = $this->bdd->prepare('SELECT adresses_sauvegardees FROM utilisateurs WHERE id=:id');
        $req->execute([':id'=>$id]);
        $u = $req->fetch();
        $adresses = json_decode($u['adresses_sauvegardees'] ?? '[]', true) ?: [];
        if (!in_array($adresse, $adresses)) {
            $adresses[] = $adresse;
            $req = $this->bdd->prepare('UPDATE utilisateurs SET adresses_sauvegardees=:a WHERE id=:id');
            return $req->execute([':a'=>json_encode($adresses, JSON_UNESCAPED_UNICODE),':id'=>$id]);
        }
        return true;
    }

    public function ajouterPoints(int $id, int $points): bool
    {
        $req = $this->bdd->prepare('UPDATE utilisateurs SET points_fidelite = points_fidelite + :p WHERE id = :id');
        return $req->execute([':p'=>$points,':id'=>$id]);
    }

    public function clientsFideles(int $limite = 10): array
    {
        $req = $this->bdd->prepare(
            'SELECT u.id, u.nom, u.prenom, u.telephone, u.points_fidelite,
                    COUNT(c.id) AS nb_commandes, COALESCE(SUM(c.montant_total),0) AS total_depense
               FROM utilisateurs u
          LEFT JOIN commandes c ON c.id_client = u.id AND c.statut != "annule"
              WHERE u.role = "client"
           GROUP BY u.id ORDER BY nb_commandes DESC LIMIT :lim'
        );
        $req->bindValue(':lim', $limite, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }

    public function obtenirLivreurs(): array
    {
        $req = $this->bdd->prepare(
            'SELECT id, nom, prenom, telephone FROM utilisateurs WHERE role="livreur" AND statut_compte="actif" ORDER BY nom'
        );
        $req->execute();
        return $req->fetchAll();
    }

    public function compterParRole(): array
    {
        $req = $this->bdd->prepare('SELECT role, COUNT(*) AS total FROM utilisateurs GROUP BY role');
        $req->execute();
        $r = [];
        foreach ($req->fetchAll() as $l) $r[$l['role']] = (int)$l['total'];
        return $r;
    }
}
