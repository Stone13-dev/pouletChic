<?php $page_active = 'livraisons'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .section-livraisons{padding:32px 0 52px}
    .statut-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600}
    .statut-en_attente{background:rgba(255,183,0,.15);color:#ffb700}
    .statut-en_preparation{background:rgba(52,152,219,.15);color:#5dade2}
    .statut-pret{background:rgba(46,204,113,.15);color:#2ecc71}
    .statut-en_livraison{background:rgba(232,133,10,.15);color:var(--orange)}
    .statut-livre{background:rgba(46,204,113,.15);color:#2ecc71}
    .statut-annule{background:rgba(231,76,60,.15);color:#e74c3c}
    .carte-livraison{border:1px solid var(--bord);border-radius:var(--rayon-lg);background:#1e1408;overflow:hidden;margin-bottom:16px;transition:.2s}
    .carte-livraison:hover{box-shadow:0 6px 24px rgba(0,0,0,.5);border-color:var(--orange-bord)}
    .cl-entete{padding:16px 20px;border-bottom:1px solid var(--bord);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
    .cl-ref{font-size:16px;font-weight:800;color:var(--orange)}
    .cl-date{font-size:12px;color:var(--texte-att)}
    .cl-corps{padding:16px 20px;display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .cl-info{font-size:13px;color:var(--texte-pri)}
    .cl-info strong{color:#fff;display:block;font-size:12px;font-weight:600;margin-bottom:2px;color:var(--texte-att);text-transform:uppercase;letter-spacing:.4px}
    .cl-pied{padding:14px 20px;border-top:1px solid var(--bord);display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:flex-end}
    .cl-prix{font-size:18px;font-weight:800;color:var(--orange);margin-right:auto}
    .btn-livreur{display:inline-flex;align-items:center;gap:6px;padding:10px 24px;border-radius:var(--rayon-sm);font-size:13px;font-weight:700;border:none;cursor:pointer;transition:.15s;text-decoration:none}
    .btn-livreur:hover{transform:translateY(-1px)}
    .btn-accepter{background:var(--orange);color:#fff}
    .btn-accepter:hover{background:var(--orange-hover)}
    .btn-confirmer{background:#2ecc71;color:#fff}
    .btn-confirmer:hover{background:#27ae60}
    .btn-annuler{background:rgba(255,255,255,.07);color:var(--texte-sec)}
    .btn-annuler:hover{background:rgba(255,255,255,.12)}
    .vide-msg{text-align:center;padding:60px 20px;color:var(--texte-sec)}
    .vide-msg div{font-size:48px;margin-bottom:12px}
    .lignes-produits{grid-column:1/-1;background:rgba(255,255,255,.03);border-radius:var(--rayon-sm);padding:12px;margin-top:4px}
    .lp-item{display:flex;align-items:center;gap:10px;padding:6px 0;border-bottom:1px solid rgba(255,255,255,.06);font-size:13px}
    .lp-item:last-child{border-bottom:none}
    .lp-qte{font-weight:700;color:var(--orange);min-width:24px}
    .lp-nom{color:#fff}
    .lp-prix{margin-left:auto;color:var(--texte-sec)}
    .lp-details{font-size:11px;color:var(--texte-att);margin-left:8px}
    @media(max-width:600px){
      .cl-corps{grid-template-columns:1fr}
      .cl-pied{flex-direction:column;align-items:stretch}
      .cl-prix{margin-right:0;text-align:center}
      .btn-livreur{justify-content:center}
    }
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_livreur.php'; ?>

<div class="hero-page">
  <h1>🚚 Mes livraisons</h1>
  <p>Commandes qui vous sont attribuées</p>
  <div class="diviseur"></div>
</div>

<section class="section-livraisons">
  <div class="conteneur">
    <?php if (empty($commandes)): ?>
    <div class="vide-msg">
      <div>🛵</div>
      <div style="font-size:18px;font-weight:700;color:var(--texte-pri);margin-bottom:6px">Aucune livraison pour le moment</div>
      <p style="font-size:13px">Vous serez notifié dès qu'une commande vous sera attribuée.</p>
    </div>
    <?php else: ?>
      <?php foreach ($commandes as $c): 
        $statut = $c['statut'];
        $lignes = $c['lignes'] ?? [];
      ?>
      <div class="carte-livraison">
        <div class="cl-entete">
          <div>
            <div class="cl-ref"><?= htmlspecialchars($c['reference']) ?></div>
            <div class="cl-date"><?= date('d/m/Y à H:i', strtotime($c['date_commande'])) ?></div>
          </div>
          <span class="statut-badge statut-<?= $statut ?>">
            <?php
              $labels = [
                'en_attente' => '⏳ En attente',
                'en_preparation' => '👨‍🍳 En préparation',
                'pret' => '✅ Prête',
                'en_livraison' => '🚚 En livraison',
                'livre' => '📦 Livrée',
                'annule' => '❌ Annulée',
              ];
              echo $labels[$statut] ?? $statut;
            ?>
          </span>
        </div>
        <div class="cl-corps">
          <div class="cl-info">
            <strong>Client</strong>
            <?= htmlspecialchars($c['nom_client'] ?? 'Non spécifié') ?>
          </div>
          <div class="cl-info">
            <strong>Téléphone</strong>
            <a href="tel:<?= htmlspecialchars($c['tel_client'] ?? '') ?>" style="color:var(--orange)"><?= htmlspecialchars($c['tel_client'] ?? '-') ?></a>
          </div>
          <div class="cl-info">
            <strong>Mode</strong>
            <?php
              $modes = ['livraison'=>'🚚 Livraison','emporter'=>'📦 Emporter','sur_place'=>'🪑 Sur place'];
              echo $modes[$c['mode_recuperation']] ?? $c['mode_recuperation'];
            ?>
          </div>
          <div class="cl-info">
            <strong>Adresse</strong>
            <?= !empty($c['adresse_livraison']) ? htmlspecialchars($c['adresse_livraison']) : '<span style="color:var(--texte-att)">Non précisée</span>' ?>
          </div>
          <div class="cl-info">
            <strong>Paiement</strong>
            <?php
              $paiements = ['especes'=>'💵 Espèces','mtn_momo'=>'📱 MTN MoMo','moov_money'=>'📱 Moov Money'];
              echo $paiements[$c['methode_paiement']] ?? $c['methode_paiement'];
            ?>
          </div>
          <?php if (!empty($lignes)): ?>
          <div class="lignes-produits">
            <strong style="font-size:11px;color:var(--texte-att);text-transform:uppercase;letter-spacing:.4px;display:block;margin-bottom:6px">Produits</strong>
            <?php foreach ($lignes as $l): ?>
            <div class="lp-item">
              <span class="lp-qte">×<?= (int)$l['quantite'] ?></span>
              <span class="lp-nom"><?= htmlspecialchars($l['nom_produit']) ?></span>
              <span class="lp-details">
                <?= htmlspecialchars($l['cuisson'] ?: '') ?>
                <?= $l['cuisson'] && $l['decoupe'] ? ' · ' : '' ?>
                <?= htmlspecialchars($l['decoupe'] ?: '') ?>
              </span>
              <span class="lp-prix"><?= number_format((int)$l['prix'] * (int)$l['quantite'], 0, ',', ' ') ?> FCFA</span>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <div class="cl-pied">
          <div class="cl-prix"><?= number_format((int)$c['montant_total'], 0, ',', ' ') ?> FCFA</div>

          <?php if ($statut === 'pret'): ?>
          <form method="POST" action="<?= BASE_URL ?>/livreur/accepter">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button type="submit" class="btn-livreur btn-accepter">✅ Accepter la livraison</button>
          </form>

          <?php elseif ($statut === 'en_livraison'): ?>
          <form method="POST" action="<?= BASE_URL ?>/livreur/confirmer">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button type="submit" class="btn-livreur btn-confirmer">📦 Confirmer la livraison</button>
          </form>

          <?php elseif ($statut === 'livre'): ?>
          <span style="font-size:13px;color:var(--texte-att)">✅ Livrée le <?= date('d/m/Y', strtotime($c['date_commande'])) ?></span>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer_client.php'; ?>
<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
<script>
function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}
</script>
</body></html>
