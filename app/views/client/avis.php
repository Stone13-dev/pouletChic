<?php $page_active = ''; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .section-avis{padding:36px 0 52px}
    .grille-avis{display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start}
    .carte-avis-item{background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:20px;margin-bottom:12px}
    .av-entete{display:flex;align-items:center;gap:12px;margin-bottom:12px}
    .av-avatar{width:40px;height:40px;background:var(--orange-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:700;color:var(--orange)}
    .av-nom{font-size:14px;font-weight:600;color:#fff}
    .av-produit{font-size:12px;color:var(--texte-att)}
    .av-date{margin-left:auto;font-size:11px;color:var(--texte-att)}
    .etoiles{font-size:16px;margin-bottom:8px}
    .av-texte{font-size:13px;color:var(--texte-pri);line-height:1.6}
    .av-reponse{background:rgba(232,133,10,.08);border-left:3px solid var(--orange);padding:10px 14px;margin-top:10px;border-radius:0 var(--rayon-sm) var(--rayon-sm) 0}
    .av-reponse strong{font-size:11px;color:var(--orange);display:block;margin-bottom:4px}
    .av-reponse p{font-size:12px;color:var(--texte-sec)}
    /* Formulaire */
    .carte-formulaire-avis{background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:24px;position:sticky;top:72px}
    .stars-select{display:flex;gap:8px;margin-bottom:4px}
    .star-btn{font-size:28px;cursor:pointer;transition:.1s;background:none;border:none;opacity:.4}
    .star-btn.sel,.star-btn:hover{opacity:1}
    @media(max-width:768px){.grille-avis{grid-template-columns:1fr}}
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>
<div class="hero-page">
  <h1>Avis clients</h1>
  <p>Ce que nos clients pensent de nos grillades</p>
  <div class="diviseur"></div>
</div>
<section class="section-avis">
  <div class="conteneur">
    <?php if (!empty($succes)): ?><div class="alerte alerte-succes" style="margin-bottom:20px">✅ Votre avis a été publié ! Merci.</div><?php endif; ?>
    <?php if (!empty($erreur)): ?><div class="alerte alerte-erreur" style="margin-bottom:20px">⚠️ <?= htmlspecialchars($erreur) ?></div><?php endif; ?>
    <div class="grille-avis">
      <div>
        <div style="font-size:15px;font-weight:700;color:#fff;margin-bottom:16px"><?= count($avis) ?> avis clients</div>
        <?php if (empty($avis)): ?>
        <div style="text-align:center;padding:40px;color:var(--texte-sec)">Aucun avis pour le moment. Soyez le premier !</div>
        <?php endif; ?>
        <?php foreach ($avis as $a): ?>
        <div class="carte-avis-item">
          <div class="av-entete">
            <div class="av-avatar"><?= strtoupper(substr($a['nom_client']??'?',0,1)) ?></div>
            <div>
              <div class="av-nom"><?= htmlspecialchars($a['nom_client']??'Client') ?></div>
              <div class="av-produit">sur <?= htmlspecialchars($a['nom_produit']??'') ?></div>
            </div>
            <div class="av-date"><?= date('d/m/Y', strtotime($a['date_avis'])) ?></div>
          </div>
          <div class="etoiles"><?= str_repeat('⭐', (int)$a['note']) ?><?= str_repeat('☆', 5-(int)$a['note']) ?></div>
          <div class="av-texte"><?= htmlspecialchars($a['commentaire']) ?></div>
          <?php if (!empty($a['reponse_admin'])): ?>
          <div class="av-reponse"><strong>🍗 Réponse de Poulet Chic</strong><p><?= htmlspecialchars($a['reponse_admin']) ?></p></div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="carte-formulaire-avis">
        <div style="font-size:16px;font-weight:700;color:#fff;margin-bottom:6px">Laisser un avis</div>
        <div style="font-size:13px;color:var(--texte-sec);margin-bottom:20px">Partagez votre expérience avec les autres clients</div>
        <?php if (empty($_SESSION['utilisateur'])): ?>
        <div class="alerte alerte-avert">Vous devez <a href="<?= BASE_URL ?>/connexion" style="color:var(--jaune);font-weight:700">vous connecter</a> pour laisser un avis.</div>
        <?php else: ?>
        <form method="POST" action="<?= BASE_URL ?>/avis" novalidate>
          <div class="form-groupe">
            <label class="form-libelle">Produit</label>
            <select name="id_produit" class="form-control" required>
              <option value="">Sélectionner un plat...</option>
              <?php foreach ($produits as $p): ?>
              <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nom']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-groupe" style="margin-top:14px">
            <label class="form-libelle">Note</label>
            <div class="stars-select" id="starsSelect">
              <?php for ($i=1;$i<=5;$i++): ?>
              <button type="button" class="star-btn <?= $i<=5?'sel':'' ?>" data-v="<?= $i ?>" onclick="setNote(<?= $i ?>)">⭐</button>
              <?php endfor; ?>
            </div>
            <input type="hidden" name="note" id="noteInput" value="5">
          </div>
          <div class="form-groupe" style="margin-top:14px">
            <label class="form-libelle">Votre commentaire</label>
            <textarea name="commentaire" class="form-control" rows="4" required placeholder="Décrivez votre expérience..."></textarea>
          </div>
          <button type="submit" class="btn btn-orange" style="width:100%;justify-content:center;margin-top:6px;padding:13px">Publier mon avis ⭐</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer_client.php'; ?>
<script>
function setNote(n){
  document.getElementById('noteInput').value=n;
  document.querySelectorAll('.star-btn').forEach(b=>{b.classList.toggle('sel',parseInt(b.dataset.v)<=n)});
}
function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}
</script>
</body></html>
