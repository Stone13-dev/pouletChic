<?php $page_active = 'connexion'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .page-connexion{min-height:calc(100vh - 56px);display:flex;align-items:center;justify-content:center;padding:40px 16px;background:radial-gradient(ellipse at 50% 0%,rgba(232,133,10,.1) 0%,transparent 60%)}
    .carte-connexion{background:#1e1408;border:1px solid rgba(255,255,255,.1);border-radius:var(--rayon-lg);padding:32px 40px;width:100%;max-width:460px;box-shadow:0 20px 60px rgba(0,0,0,.5)}
    .connexion-titre{font-size:22px;font-weight:800;text-align:center;color:#fff;margin-bottom:6px}
    .connexion-sous{font-size:13px;color:var(--texte-sec);text-align:center;margin-bottom:24px}
    .rangee-champs{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .btn-principal{width:100%;background:var(--orange);color:#fff;border:none;padding:13px;border-radius:var(--rayon-sm);font-size:15px;font-weight:700;cursor:pointer;transition:.15s;margin-top:4px}
    .btn-principal:hover{background:var(--orange-hover)}
    .lien-retour{display:block;text-align:center;font-size:13px;color:var(--texte-sec);margin-top:18px}
    .lien-retour a{color:var(--orange);font-weight:600}
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>
<div class="page-connexion">
  <div class="carte-connexion">
    <div style="text-align:center;margin-bottom:24px;font-size:40px;">🍗</div>
    <h1 class="connexion-titre">Créer un compte</h1>
    <p class="connexion-sous"><?= $ref_commande ? 'Créez votre compte pour suivre votre commande' : 'Rejoignez Poulet Chic et commandez facilement' ?></p>
    <?php if (!empty($erreur)): ?><div class="alerte alerte-erreur">⚠️ <?= htmlspecialchars($erreur) ?></div><?php endif; ?>
    <?php if ($ref_commande): ?>
    <div style="background:rgba(232,133,10,.1);border:1px solid rgba(232,133,10,.3);border-radius:var(--rayon-sm);padding:12px 16px;font-size:13px;color:var(--orange);margin-bottom:18px">
      📦 Créez un compte pour lier votre commande <strong><?= htmlspecialchars($ref_commande) ?></strong> et la suivre en temps réel.
    </div>
    <?php endif; ?>
    <form method="POST" action="<?= BASE_URL ?>/inscription" novalidate>
      <input type="hidden" name="ref_commande" value="<?= htmlspecialchars($ref_commande) ?>">
      <div class="rangee-champs" style="margin-bottom:14px">
        <div class="form-groupe"><label class="form-libelle">Prénom</label><input type="text" name="prenom" class="form-control" required value="<?= htmlspecialchars($_POST['prenom']??'') ?>"></div>
        <div class="form-groupe"><label class="form-libelle">Nom</label><input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($_POST['nom']??'') ?>"></div>
      </div>
      <div class="form-groupe"><label class="form-libelle">Email</label><input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email']??'') ?>"></div>
      <div class="form-groupe" style="margin-top:14px"><label class="form-libelle">Téléphone</label><input type="tel" name="telephone" class="form-control" required placeholder="01 XX XX XX XX" value="<?= htmlspecialchars($tel_prefill ?: ($_POST['telephone']??'')) ?>"></div>
      <div class="rangee-champs" style="margin-top:14px">
        <div class="form-groupe"><label class="form-libelle">Mot de passe</label><input type="password" name="mot_de_passe" class="form-control" required placeholder="Min. 6 caractères"></div>
        <div class="form-groupe"><label class="form-libelle">Confirmer</label><input type="password" name="mot_de_passe2" class="form-control" required placeholder="Retaper..."></div>
      </div>
      <button type="submit" class="btn-principal" style="margin-top:18px"><?= $ref_commande ? '✅ Créer mon compte et suivre' : 'Créer mon compte →' ?></button>
    </form>
    <div class="lien-retour">Déjà un compte ? <a href="<?= BASE_URL ?>/connexion<?= $ref_commande ? '?ref='.urlencode($ref_commande) : '' ?>">Se connecter</a></div>
  </div>
</div>
<script>function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}</script>
</body></html>
