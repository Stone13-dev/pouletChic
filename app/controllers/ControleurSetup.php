<?php
// app/controllers/ControleurSetup.php
// USAGE UNIQUE — Supprimer après utilisation

require_once __DIR__ . '/../../config/base_de_donnees.php';

class ControleurSetup
{
    public function executer(): void
    {
        $comptes = [
            ['admin@pouletchic.com',   'password'],
            ['gerant@pouletchic.com',  'password'],
            ['livreur@pouletchic.com', 'password'],
            ['alice@example.com',      'password'],
        ];

        echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">';
        echo '<title>Setup — Poulet Chic</title>';
        echo '<style>body{font-family:sans-serif;max-width:600px;margin:60px auto;padding:20px;}
              .ok{color:#16a34a;} .err{color:#dc2626;}
              .warn{background:#fee2e2;border:1px solid #fca5a5;padding:16px;border-radius:8px;margin-top:20px;}
              h2{color:#E8850A;}</style></head><body>';
        echo '<h2>🍗 Poulet Chic — Initialisation des mots de passe</h2>';

        try {
            $bdd = BaseDeDonnees::getInstance();
            $nb  = 0;
            foreach ($comptes as [$email, $mdp]) {
                $hash = password_hash($mdp, PASSWORD_BCRYPT, ['cost' => 10]);
                $req  = $bdd->prepare(
                    'UPDATE utilisateurs SET mot_de_passe = :hash WHERE email = :email'
                );
                $ok = $req->execute([':hash' => $hash, ':email' => $email]);
                if ($ok && $req->rowCount() > 0) {
                    echo '<p class="ok">✅ Hash mis à jour : <strong>' . htmlspecialchars($email) . '</strong></p>';
                    $nb++;
                } else {
                    echo '<p class="err">❌ Email non trouvé : <strong>' . htmlspecialchars($email) . '</strong></p>';
                }
            }
            echo '<p><strong>' . $nb . ' compte(s) mis à jour.</strong></p>';
            echo '<p>Mot de passe de tous les comptes : <code>password</code></p>';
            echo '<p><a href="' . BASE_URL . '/connexion">→ Aller à la page de connexion</a></p>';
        } catch (Exception $e) {
            echo '<p class="err">Erreur BDD : ' . htmlspecialchars($e->getMessage()) . '</p>';
        }

        echo '<div class="warn"><strong>⚠️ IMPORTANT :</strong> Supprimez le fichier<br>
              <code>app/controllers/ControleurSetup.php</code><br>
              après utilisation !</div>';
        echo '</body></html>';
    }
}
