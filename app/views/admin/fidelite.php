<?php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/admin.css">
</head>
<body class="corps-admin">
<?php include __DIR__ . '/../includes/navbar_admin.php'; ?>
<div class="contenu-admin">
  <div class="rangee-titre-admin">
    <div><h1 class="titre-page-admin">Programme de fidélité</h1><nav class="fil-ariane">Admin › Fidélité</nav></div>
  </div>

  <!-- Règles du programme -->
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px">
    <div class="kpi4" style="border-color:rgba(232,133,10,.3)">
      <div class="k4-libelle">Règle d'accumulation</div>
      <div class="k4-valeur" style="font-size:16px;color:var(--orange)">1 pt / 100 FCFA</div>
      <div style="font-size:12px;color:var(--texte-sec);margin-top:6px">Attribués automatiquement à la confirmation</div>
    </div>
    <div class="kpi4" style="border-color:rgba(74,222,128,.3)">
      <div class="k4-libelle">Seuil de récompense</div>
      <div class="k4-valeur" style="font-size:16px;color:var(--vert)">500 pts</div>
      <div style="font-size:12px;color:var(--texte-sec);margin-top:6px">= Réduction de 500 FCFA sur commande</div>
    </div>
    <div class="kpi4" style="border-color:rgba(96,165,250,.3)">
      <div class="k4-libelle">Clients fidèles</div>
      <div class="k4-valeur" style="font-size:16px;color:var(--bleu)"><?= count($clients) ?></div>
      <div style="font-size:12px;color:var(--texte-sec);margin-top:6px">ayant accumulé des points</div>
    </div>
  </div>

  <!-- Classement clients -->
  <div class="carte-graphe">
    <div class="graphe-entete"><div><h3>Classement des clients fidèles</h3><p>Triés par nombre de commandes</p></div></div>
    <?php if (empty($clients)): ?>
    <div style="text-align:center;padding:40px;color:var(--texte-sec)"><div style="font-size:48px;margin-bottom:12px">🏆</div><div>Aucun client fidèle pour le moment</div></div>
    <?php else: ?>
    <div class="enveloppe-tableau"><table class="tableau-admin">
      <thead><tr><th>Rang</th><th>Client</th><th>Commandes</th><th>Total dépensé</th><th>Points</th><th>Niveau</th></tr></thead>
      <tbody>
        <?php foreach ($clients as $i => $c):
          $pts = (int)($c['points_fidelite']??0);
          if ($pts >= 2000) { $niveau='🥇 VIP'; $badge='badge-orange'; }
          elseif ($pts >= 1000) { $niveau='🥈 Gold'; $badge='badge-jaune'; }
          elseif ($pts >= 500)  { $niveau='🥉 Silver'; $badge='badge-bleu'; }
          else                   { $niveau='Bronze'; $badge='badge-gris'; }
        ?>
        <tr>
          <td style="font-weight:800;color:var(--orange);font-size:16px"><?= $i===0?'🥇':($i===1?'🥈':($i===2?'🥉':'#'.($i+1))) ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:36px;height:36px;background:var(--orange-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--orange)"><?= strtoupper(substr($c['prenom']??'C',0,1)) ?></div>
              <div>
                <div style="font-size:13px;font-weight:600;color:#fff"><?= htmlspecialchars(($c['prenom']??'').' '.($c['nom']??'')) ?></div>
                <div style="font-size:11px;color:var(--texte-att)"><?= htmlspecialchars($c['telephone']??'') ?></div>
              </div>
            </div>
          </td>
          <td style="font-weight:700;color:var(--vert)"><?= (int)$c['nb_commandes'] ?> cmd</td>
          <td style="font-weight:700;color:var(--orange)"><?= number_format($c['total_depense'],0,',',' ') ?> FCFA</td>
          <td>
            <div style="font-size:14px;font-weight:800;color:#fff"><?= number_format($pts) ?></div>
            <div style="font-size:10px;color:var(--texte-att)">points</div>
          </td>
          <td><span class="badge <?= $badge ?>"><?= $niveau ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </div>

  <!-- Programme de niveaux -->
  <div class="carte-graphe" style="margin-top:16px">
    <div class="graphe-entete"><div><h3>Niveaux du programme</h3></div></div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:8px">
      <?php foreach ([
        ['Bronze','0 – 499 pts','badge-gris','🥉','Accès standard'],
        ['Silver','500 – 999 pts','badge-bleu','🥈','Réduction 500 FCFA'],
        ['Gold','1 000 – 1 999 pts','badge-jaune','🥇','Réduction 1 000 FCFA'],
        ['VIP','2 000+ pts','badge-orange','👑','Livraison gratuite + -15%'],
      ] as [$nom,$pts,$badge,$ico,$avantage]): ?>
      <div style="background:rgba(255,255,255,.04);border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:18px;text-align:center">
        <div style="font-size:32px;margin-bottom:8px"><?= $ico ?></div>
        <div style="font-size:14px;font-weight:800;color:#fff;margin-bottom:4px"><?= $nom ?></div>
        <span class="badge <?= $badge ?>" style="margin-bottom:8px;display:inline-block"><?= $pts ?></span>
        <div style="font-size:11px;color:var(--texte-sec)"><?= $avantage ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php include __DIR__ . '/../includes/footer_admin.php'; ?>
</div>
<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body></html>
