<?php
$page_active = 'connexion';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .page-connexion {
      min-height: calc(100vh - 56px);
      display: flex; align-items: center; justify-content: center;
      padding: 40px 16px;
      background: radial-gradient(ellipse at 50% 0%, rgba(232,133,10,.1) 0%, transparent 60%);
    }
    .carte-connexion {
      background: #1e1408; border: 1px solid rgba(255,255,255,.1);
      border-radius: var(--rayon-lg); padding: 36px 40px;
      width: 100%; max-width: 420px;
      box-shadow: 0 20px 60px rgba(0,0,0,.5);
    }
    .connexion-logo { display:flex; align-items:center; gap:10px; margin-bottom:28px; justify-content:center; }
    .connexion-logo .logo-boite { width:44px; height:44px; background:var(--orange);
      border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; }
    .connexion-logo .logo-texte strong { display:block; font-size:17px; font-weight:700; color:#fff; }
    .connexion-logo .logo-texte span   { font-size:11px; color:var(--texte-att); text-transform:uppercase; letter-spacing:.5px; }
    .connexion-titre { font-size:22px; font-weight:800; text-align:center; color:#fff; margin-bottom:6px; }
    .connexion-sous  { font-size:13px; color:var(--texte-sec); text-align:center; margin-bottom:28px; }
    .btn-connexion { width:100%; background:var(--orange); color:#fff; border:none;
                     padding:13px; border-radius:var(--rayon-sm); font-size:15px;
                     font-weight:700; cursor:pointer; transition:.15s; margin-top:6px; }
    .btn-connexion:hover { background:var(--orange-hover); }
    .separateur { display:flex; align-items:center; gap:12px; margin:20px 0; color:var(--texte-att); font-size:12px; }
    .separateur::before, .separateur::after { content:''; flex:1; height:1px; background:var(--bord); }
    .lien-retour { display:block; text-align:center; font-size:13px; color:var(--texte-sec); margin-top:18px; }
    .lien-retour a { color:var(--orange); font-weight:600; }
    .roles-demo { background:var(--orange-light); border:1px solid var(--orange-bord);
                  border-radius:var(--rayon-sm); padding:12px 14px; margin-bottom:22px; font-size:12px; }
    .roles-demo strong { display:block; color:var(--orange); margin-bottom:6px; }
    .roles-demo table { width:100%; border-collapse:collapse; }
    .roles-demo td { padding:3px 6px; color:var(--texte-sec); }
    .roles-demo td:first-child { font-weight:600; color:var(--texte-att); width:70px; }
    .toggle-mdp { float:right; cursor:pointer; color:var(--orange); font-size:12px; font-weight:400; }
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>

<div class="page-connexion">
  <div class="carte-connexion">
    <div class="connexion-logo">
      <div class="logo-boite">🍗</div>
      <div class="logo-texte">
        <strong>Poulet Chic</strong>
        <span>Grillades & Livraison</span>
      </div>
    </div>
    <h1 class="connexion-titre">Connexion</h1>
    <p class="connexion-sous"><?= $ref_commande ? 'Connectez-vous pour suivre votre commande' : 'Accédez à votre espace personnel' ?></p>

    <?php if (!empty($erreur)): ?>
    <div class="alerte alerte-erreur">⚠️ <?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <?php if ($ref_commande): ?>
    <div style="background:rgba(232,133,10,.1);border:1px solid rgba(232,133,10,.3);border-radius:var(--rayon-sm);padding:12px 16px;font-size:13px;color:var(--orange);margin-bottom:18px">
      📦 Connectez-vous pour lier votre commande <strong><?= htmlspecialchars($ref_commande) ?></strong> et la suivre en temps réel.
    </div>
    <?php endif; ?>

    <div class="roles-demo">
      <strong>Comptes de démonstration</strong>
      <table>
        <tr><td>Admin</td>  <td>admin@pouletchic.com</td></tr>
        <tr><td>Gérant</td> <td>gerant@pouletchic.com</td></tr>
        <tr><td>Livreur</td><td>livreur@pouletchic.com</td></tr>
        <tr><td>Client</td> <td>alice@example.com</td></tr>
        <tr><td colspan="2" style="color:var(--orange);font-weight:600;padding-top:4px;">Mot de passe : <code style="background:rgba(255,255,255,.08);padding:1px 5px;border-radius:4px;">password</code></td></tr>
      </table>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/connexion" novalidate>
      <input type="hidden" name="ref_commande" value="<?= htmlspecialchars($ref_commande) ?>">
      <div class="form-groupe">
        <label class="form-libelle" for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="votre@email.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               required autocomplete="email">
      </div>
      <div class="form-groupe">
        <label class="form-libelle" for="mot_de_passe">
          Mot de passe
          <span class="toggle-mdp" id="toggleMdp" onclick="basculerMdp()">Afficher</span>
        </label>
        <input type="password" id="mot_de_passe" name="mot_de_passe"
               class="form-control" placeholder="••••••••"
               required autocomplete="current-password">
      </div>
      <button type="submit" class="btn-connexion"><?= $ref_commande ? '✅ Se connecter et suivre' : 'Se connecter →' ?></button>
    </form>

    <div class="separateur">ou</div>
    <div class="lien-retour">
      <?php if ($ref_commande): ?>
      Pas encore de compte ? <a href="<?= BASE_URL ?>/inscription?ref=<?= urlencode($ref_commande) ?>&tel=">Créer un compte</a>
      <?php else: ?>
      Pas encore de compte ? <a href="<?= BASE_URL ?>/inscription">Créer un compte</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function basculerMdp(){
  const c=document.getElementById('mot_de_passe'), l=document.getElementById('toggleMdp');
  const v=c.type==='text'; c.type=v?'password':'text'; l.textContent=v?'Afficher':'Masquer';
}
function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}
</script>
</body>
</html>
