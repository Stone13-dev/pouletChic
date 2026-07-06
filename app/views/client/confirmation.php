<?php $page_active = ''; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .page-confirm{min-height:calc(100vh - 56px);display:flex;align-items:center;justify-content:center;padding:40px 16px;text-align:center}
    .carte-confirm{background:#1e1408;border:1px solid rgba(74,222,128,.25);border-radius:var(--rayon-lg);padding:48px 40px;max-width:500px;width:100%}
    .ic-succes{font-size:72px;display:block;margin-bottom:16px}
    .ref-cmd{background:var(--orange-light);border:1px solid var(--orange-bord);border-radius:var(--rayon-sm);padding:12px 20px;font-size:18px;font-weight:800;color:var(--orange);margin:20px 0;letter-spacing:1px}
    .etapes-track{display:flex;justify-content:space-between;margin:28px 0 32px;gap:8px}
    .et-item{flex:1;text-align:center}
    .et-cercle{width:32px;height:32px;border-radius:50%;background:var(--vert-bg);border:2px solid var(--vert);color:var(--vert);display:flex;align-items:center;justify-content:center;font-size:14px;margin:0 auto 6px;font-weight:700}
    .et-cercle.attente{background:var(--orange-light);border-color:var(--orange);color:var(--orange)}
    .et-label{font-size:11px;color:var(--texte-sec)}
    .btn-suivi{display:inline-block;background:var(--orange);color:#fff;padding:12px 28px;border-radius:var(--rayon-sm);font-weight:700;font-size:14px;margin:6px}
    .btn-contour-conf{display:inline-block;border:1px solid rgba(255,255,255,.2);color:#fff;padding:12px 28px;border-radius:var(--rayon-sm);font-size:14px;margin:6px}
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>
<div class="page-confirm">
  <div class="carte-confirm">
    <span class="ic-succes">✅</span>
    <h1 style="font-size:24px;font-weight:800;color:#fff;margin-bottom:8px">Commande confirmée !</h1>
    <p style="color:var(--texte-sec);margin-bottom:4px">Merci pour votre commande. Votre référence :</p>
    <div class="ref-cmd"><?= htmlspecialchars($ref) ?></div>
    <p style="color:var(--texte-sec);font-size:13px;margin-bottom:16px">Vous pouvez suivre l'état de votre commande en temps réel.</p>
    <?php if ($paiement_message): ?>
    <p style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.25);border-radius:var(--rayon-sm);padding:12px 16px;font-size:13px;color:var(--vert);margin-bottom:20px"><?= htmlspecialchars($paiement_message) ?></p>
    <?php endif; ?>
    <div class="etapes-track">
      <div class="et-item"><div class="et-cercle attente">✓</div><div class="et-label">Reçue</div></div>
      <div class="et-item"><div class="et-cercle" style="background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.15);color:#666">⏳</div><div class="et-label">Préparation</div></div>
      <div class="et-item"><div class="et-cercle" style="background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.15);color:#666">🚚</div><div class="et-label">Livraison</div></div>
      <div class="et-item"><div class="et-cercle" style="background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.15);color:#666">🏠</div><div class="et-label">Livré</div></div>
    </div>
    <div style="display:flex;flex-wrap:wrap;justify-content:center">
      <?php if ($est_invite): ?>
      <a href="<?= BASE_URL ?>/inscription?ref=<?= urlencode($ref) ?>&tel=<?= urlencode($telephone_invite) ?>" class="btn-suivi">📝 Créer un compte et suivre ma commande</a>
      <?php else: ?>
      <a href="<?= BASE_URL ?>/suivi?ref=<?= urlencode($ref) ?>" class="btn-suivi">📍 Suivre ma commande</a>
      <?php endif; ?>
      <a href="<?= BASE_URL ?>/grillades" class="btn-contour-conf">Commander à nouveau</a>
    </div>
    <?php if ($est_invite): ?>
    <div style="margin-top:16px;background:rgba(232,133,10,.1);border:1px solid rgba(232,133,10,.3);border-radius:var(--rayon-sm);padding:14px 16px">
      <p style="font-size:13px;color:var(--orange);font-weight:600">📞 Vous recevrez un appel du livreur dès que votre commande sera prête.</p>
      <p style="font-size:12px;color:var(--texte-att);margin-top:4px">Créez un compte pour suivre l'avancement en temps réel.</p>
    </div>
    <?php endif; ?>
    <div style="margin-top:24px;padding-top:20px;border-top:1px solid rgba(255,255,255,.08)">
      <p style="font-size:13px;color:var(--texte-sec);margin-bottom:10px">Une question ? Contactez-nous :</p>
      <a href="https://wa.me/22997000000?text=Bonjour%2C%20ma%20commande%20<?= urlencode($ref) ?>" target="_blank" style="display:inline-flex;align-items:center;gap:8px;background:#25D366;color:#fff;padding:10px 20px;border-radius:var(--rayon-sm);font-weight:600;font-size:13px">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="#fff" style="vertical-align:middle"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg> WhatsApp
      </a>
    </div>
  </div>
</div>
<script>function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}</script>
</body></html>
