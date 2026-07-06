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
    <div><h1 class="titre-page-admin">Avis clients</h1><nav class="fil-ariane">Admin › Avis</nav></div>
    <span class="badge badge-orange"><?= count($avis) ?> avis</span>
  </div>

  <?php if (empty($avis)): ?>
  <div style="text-align:center;padding:60px;color:var(--texte-sec)"><div style="font-size:48px;margin-bottom:12px">⭐</div><div>Aucun avis pour le moment</div></div>
  <?php endif; ?>

  <?php foreach ($avis as $a): ?>
  <div style="background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:20px;margin-bottom:12px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;flex-wrap:wrap">
      <div style="width:40px;height:40px;background:var(--orange-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--orange)"><?= strtoupper(substr($a['nom_client']??'?',0,1)) ?></div>
      <div>
        <div style="font-size:14px;font-weight:600;color:#fff"><?= htmlspecialchars($a['nom_client']??'Client') ?></div>
        <div style="font-size:11px;color:var(--texte-att)">sur <?= htmlspecialchars($a['nom_produit']??'') ?> · <?= date('d/m/Y', strtotime($a['date_avis'])) ?></div>
      </div>
      <div style="margin-left:auto;font-size:18px"><?= str_repeat('⭐', (int)$a['note']) ?><?= str_repeat('☆', 5-(int)$a['note']) ?></div>
      <?php
        $cl=['1'=>'badge-rouge','2'=>'badge-rouge','3'=>'badge-jaune','4'=>'badge-vert','5'=>'badge-vert'];
      ?>
      <span class="badge <?= $cl[$a['note']]??'badge-gris' ?>"><?= $a['note'] ?>/5</span>
    </div>
    <div style="font-size:13px;color:var(--texte-pri);line-height:1.6;margin-bottom:12px"><?= htmlspecialchars($a['commentaire']) ?></div>
    <?php if (!empty($a['reponse_admin'])): ?>
    <div style="background:rgba(232,133,10,.08);border-left:3px solid var(--orange);padding:10px 14px;border-radius:0 var(--rayon-sm) var(--rayon-sm) 0;margin-bottom:10px">
      <div style="font-size:11px;font-weight:700;color:var(--orange);margin-bottom:4px">✅ Réponse publiée</div>
      <div style="font-size:12px;color:var(--texte-sec)"><?= htmlspecialchars($a['reponse_admin']) ?></div>
    </div>
    <?php endif; ?>
    <form method="POST" action="<?= BASE_URL ?>/admin/avis" style="display:flex;gap:8px">
      <input type="hidden" name="action" value="repondre">
      <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
      <input type="text" name="reponse" class="form-control" placeholder="Répondre à cet avis..." value="<?= htmlspecialchars($a['reponse_admin']??'') ?>" style="flex:1">
      <button type="submit" class="btn btn-orange btn-sm">Répondre</button>
    </form>
  </div>
  <?php endforeach; ?>

  <?php include __DIR__ . '/../includes/footer_admin.php'; ?>
</div>
<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body></html>
