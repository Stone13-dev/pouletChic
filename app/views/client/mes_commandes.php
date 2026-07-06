<?php $page_active = ''; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .section-commandes{padding:36px 0 52px}
    .carte-cmd-hist{background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:18px 20px;margin-bottom:12px;display:flex;align-items:center;gap:16px;transition:.2s}
    .carte-cmd-hist:hover{border-color:var(--orange-bord)}
    .cmd-ref{font-size:15px;font-weight:800;color:#fff}
    .cmd-date{font-size:12px;color:var(--texte-att);margin-top:2px}
    .cmd-droite{margin-left:auto;text-align:right}
    .cmd-total{font-size:16px;font-weight:700;color:var(--orange)}
    .cmd-mode{font-size:11px;color:var(--texte-att);margin-top:2px}
    .btn-recommander{background:var(--orange-light);border:1px solid var(--orange-bord);color:var(--orange);padding:8px 16px;border-radius:var(--rayon-sm);font-size:12px;font-weight:700;cursor:pointer;transition:.15s;text-decoration:none}
    .btn-recommander:hover{background:var(--orange);color:#fff}
    .vide-msg{text-align:center;padding:60px 0;color:var(--texte-sec)}
    .vide-msg .big-emoji{font-size:64px;display:block;margin-bottom:16px}
    @media(max-width:600px){.carte-cmd-hist{flex-wrap:wrap}}
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>
<div class="hero-page">
  <h1>Mes commandes</h1>
  <p>Retrouvez l'historique de toutes vos commandes</p>
  <div class="diviseur"></div>
</div>
<section class="section-commandes">
  <div class="conteneur">
    <?php if (empty($commandes)): ?>
    <div class="vide-msg">
      <span class="big-emoji">📦</span>
      <div style="font-size:18px;font-weight:700;color:#fff;margin-bottom:8px">Aucune commande</div>
      <p>Vous n'avez pas encore passé de commande.</p>
      <a href="<?= BASE_URL ?>/grillades" class="btn btn-orange btn-lg" style="display:inline-flex;margin-top:20px">🍗 Voir le menu</a>
    </div>
    <?php else: ?>
    <?php
      $couleurs=['en_attente'=>'badge-jaune','en_preparation'=>'badge-orange','pret'=>'badge-bleu','en_livraison'=>'badge-orange','livre'=>'badge-vert','annule'=>'badge-rouge'];
      $labels=['en_attente'=>'En attente','en_preparation'=>'En préparation','pret'=>'Prête','en_livraison'=>'En livraison','livre'=>'Livrée ✓','annule'=>'Annulée'];
    ?>
    <?php foreach ($commandes as $c): ?>
    <div class="carte-cmd-hist">
      <div style="font-size:28px"><?= $c['mode_recuperation']==='livraison'?'🚚':($c['mode_recuperation']==='emporter'?'📦':'🪑') ?></div>
      <div>
        <div class="cmd-ref"><?= htmlspecialchars($c['reference']) ?></div>
        <div class="cmd-date"><?= date('d/m/Y à H:i', strtotime($c['date_commande'])) ?></div>
        <div style="margin-top:6px"><span class="badge <?= $couleurs[$c['statut']]??'badge-gris' ?>"><?= $labels[$c['statut']]??$c['statut'] ?></span></div>
      </div>
      <div class="cmd-droite">
        <div class="cmd-total"><?= number_format($c['montant_total'],0,',',' ') ?> FCFA</div>
        <div class="cmd-mode"><?= ucfirst($c['methode_paiement']??'') ?></div>
      </div>
      <div style="display:flex;flex-direction:column;gap:6px;margin-left:8px">
        <a href="<?= BASE_URL ?>/suivi?ref=<?= urlencode($c['reference']) ?>" class="btn-recommander">📍 Suivi</a>
        <a href="<?= BASE_URL ?>/grillades" class="btn-recommander">🔁 Recommander</a>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer_client.php'; ?>
<script>function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}</script>
</body></html>
