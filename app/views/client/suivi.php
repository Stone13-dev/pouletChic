<?php $page_active = ''; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .section-suivi{padding:36px 0 52px}
    .carte-suivi{background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:28px;margin-bottom:20px}
    .barre-rech{display:flex;gap:10px;margin-bottom:28px}
    .input-ref{flex:1;padding:11px 16px;background:rgba(255,255,255,.07);border:1px solid var(--bord);border-radius:var(--rayon-sm);color:#fff;font-size:14px;outline:none}
    .input-ref:focus{border-color:var(--orange)}
    .btn-rech{background:var(--orange);color:#fff;border:none;padding:11px 24px;border-radius:var(--rayon-sm);font-weight:700;cursor:pointer}
    /* Timeline */
    .timeline{position:relative;padding:20px 0}
    .timeline::before{content:'';position:absolute;left:20px;top:0;bottom:0;width:2px;background:rgba(255,255,255,.1)}
    .tl-item{display:flex;gap:20px;margin-bottom:24px;position:relative}
    .tl-point{width:40px;height:40px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:18px;position:relative;z-index:2}
    .tl-point.fait{background:var(--vert-bg);border:2px solid var(--vert)}
    .tl-point.actif{background:var(--orange-light);border:2px solid var(--orange);animation:pulse 1.5s infinite}
    .tl-point.attente{background:rgba(255,255,255,.05);border:2px solid rgba(255,255,255,.15)}
    @keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(232,133,10,.4)}50%{box-shadow:0 0 0 8px rgba(232,133,10,0)}}
    .tl-corps{padding-top:8px}
    .tl-titre{font-size:15px;font-weight:700;color:#fff}
    .tl-sous{font-size:12px;color:var(--texte-sec);margin-top:3px}
    /* Infos commande */
    .info-cmd-grille{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px}
    .info-cmd-item{background:rgba(255,255,255,.04);border-radius:var(--rayon-sm);padding:14px}
    .ici-label{font-size:11px;color:var(--texte-att);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px}
    .ici-val{font-size:14px;font-weight:600;color:#fff}
    /* Lignes */
    .ligne-prod{display:flex;gap:12px;padding:10px 0;border-bottom:1px solid var(--bord-clair)}
    .lp-icone{width:36px;height:36px;background:var(--orange-light);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
    .lp-nom{font-size:13px;font-weight:600;color:#fff}
    .lp-meta{font-size:11px;color:var(--texte-att);margin-top:2px}
    .lp-prix{margin-left:auto;font-size:13px;font-weight:700;color:var(--orange)}
    .statut-badge-large{font-size:13px;font-weight:700;padding:8px 18px;border-radius:20px}
    @media(max-width:600px){.info-cmd-grille{grid-template-columns:1fr}}
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>
<div class="hero-page">
  <h1>Suivi de commande</h1>
  <p>Entrez votre référence pour suivre votre commande en temps réel</p>
  <div class="diviseur"></div>
</div>
<section class="section-suivi">
  <div class="conteneur">
    <form method="GET" action="<?= BASE_URL ?>/suivi">
      <div class="barre-rech">
        <input class="input-ref" name="ref" type="text" placeholder="Ex: CMD-AB12CD34" value="<?= htmlspecialchars($_GET['ref']??'') ?>">
        <button type="submit" class="btn-rech">🔍 Rechercher</button>
      </div>
    </form>

    <?php if (isset($commande) && $commande): ?>
    <?php
      $statuts = ['en_attente'=>0,'en_preparation'=>1,'pret'=>2,'en_livraison'=>3,'livre'=>4];
      $idx_actuel = $statuts[$commande['statut']] ?? 0;
      $etapes = [
        ['emoji'=>'📋','label'=>'Commande reçue','sous'=>'Votre commande a été reçue'],
        ['emoji'=>'🔥','label'=>'En préparation','sous'=>'Nos cuisiniers préparent votre grillade'],
        ['emoji'=>'✅','label'=>'Prête','sous'=>'Votre commande est prête'],
        ['emoji'=>'🚚','label'=>'En livraison','sous'=>'Le livreur est en route'],
        ['emoji'=>'🏠','label'=>'Livrée','sous'=>'Commande livrée avec succès !'],
      ];
    ?>
    <div class="carte-suivi">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px">
        <div>
          <div style="font-size:20px;font-weight:800;color:#fff"><?= htmlspecialchars($commande['reference']) ?></div>
          <div style="font-size:12px;color:var(--texte-sec);margin-top:2px">Commande du <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?></div>
        </div>
        <?php
          $couleurs=['en_attente'=>'badge-jaune','en_preparation'=>'badge-orange','pret'=>'badge-bleu','en_livraison'=>'badge-orange','livre'=>'badge-vert','annule'=>'badge-rouge'];
          $labels=['en_attente'=>'En attente','en_preparation'=>'En préparation','pret'=>'Prête','en_livraison'=>'En livraison','livre'=>'Livrée','annule'=>'Annulée'];
        ?>
        <span class="badge <?= $couleurs[$commande['statut']]??'badge-gris' ?> statut-badge-large">
          <?= $labels[$commande['statut']] ?? $commande['statut'] ?>
        </span>
      </div>
      <div class="info-cmd-grille">
        <div class="info-cmd-item"><div class="ici-label">Mode</div><div class="ici-val"><?= $commande['mode_recuperation']==='livraison'?'🚚 Livraison':($commande['mode_recuperation']==='emporter'?'📦 À emporter':'🪑 Sur place') ?></div></div>
        <div class="info-cmd-item"><div class="ici-label">Paiement</div><div class="ici-val"><?= htmlspecialchars(strtoupper($commande['methode_paiement']??'')) ?></div></div>
        <div class="info-cmd-item"><div class="ici-label">Total</div><div class="ici-val" style="color:var(--orange)"><?= number_format($commande['montant_total'],0,',',' ') ?> FCFA</div></div>
      </div>
      <?php if (!empty($commande['adresse_livraison'])): ?>
      <div style="background:rgba(255,255,255,.04);border-radius:var(--rayon-sm);padding:12px;margin-bottom:16px;font-size:13px;color:var(--texte-sec)">
        📍 Livraison à : <strong style="color:#fff"><?= htmlspecialchars($commande['adresse_livraison']) ?></strong>
        <?php if (!empty($commande['nom_livreur'])): ?>
        <span style="margin-left:12px">🛵 Livreur : <strong style="color:var(--orange)"><?= htmlspecialchars($commande['nom_livreur']) ?></strong></span>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <!-- Timeline -->
      <div class="timeline">
        <?php foreach ($etapes as $i => $e): ?>
        <div class="tl-item">
          <div class="tl-point <?= $i < $idx_actuel ? 'fait' : ($i === $idx_actuel ? 'actif' : 'attente') ?>">
            <?= $i <= $idx_actuel ? $e['emoji'] : '○' ?>
          </div>
          <div class="tl-corps">
            <div class="tl-titre" style="color:<?= $i > $idx_actuel ? 'var(--texte-att)' : '#fff' ?>"><?= $e['label'] ?></div>
            <div class="tl-sous"><?= $e['sous'] ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <!-- Lignes produits -->
    <div class="carte-suivi">
      <div style="font-size:15px;font-weight:700;color:#fff;margin-bottom:14px">Détail de la commande</div>
      <?php foreach ($lignes as $l): ?>
      <div class="ligne-prod">
        <div class="lp-icone"><?= htmlspecialchars($l['icone']??'🍗') ?></div>
        <div>
          <div class="lp-nom"><?= htmlspecialchars($l['nom_produit']) ?></div>
          <div class="lp-meta"><?= htmlspecialchars(implode(' · ', array_filter([$l['cuisson'],$l['decoupe'],$l['accompagnement']]))) ?></div>
        </div>
        <div class="lp-prix"><?= $l['quantite'] ?> × <?= number_format($l['prix'],0,',',' ') ?> FCFA</div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php elseif (!empty($_GET['ref'])): ?>
    <div class="alerte alerte-erreur">⚠️ Aucune commande trouvée pour la référence "<?= htmlspecialchars($_GET['ref']) ?>". Vérifiez votre email de confirmation.</div>
    <?php endif; ?>

    <div style="text-align:center;margin-top:24px">
      <p style="color:var(--texte-sec);margin-bottom:12px;font-size:13px">Un problème avec votre commande ?</p>
      <a href="https://wa.me/22997000000" target="_blank" style="display:inline-flex;align-items:center;gap:8px;background:#25D366;color:#fff;padding:12px 24px;border-radius:var(--rayon-sm);font-weight:700;font-size:14px;margin:4px"><svg viewBox="0 0 24 24" width="18" height="18" fill="#fff"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg> WhatsApp</a>
      <a href="tel:+22997000000" style="display:inline-flex;align-items:center;gap:8px;background:var(--orange);color:#fff;padding:12px 24px;border-radius:var(--rayon-sm);font-weight:700;font-size:14px;margin:4px">📞 Appeler</a>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer_client.php'; ?>
<script>function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}</script>
</body></html>
