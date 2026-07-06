<?php
$page_active = 'contact';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .section-contact { padding:40px 0 52px; }
    .grille-contact { display:grid; grid-template-columns:1fr 300px; gap:28px; align-items:start; }
    .carte-formulaire { background:#1e1408; border:1px solid var(--bord);
                        border-radius:var(--rayon-lg); padding:28px; }
    .rangee-champs { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .btn-envoyer { width:100%; background:var(--orange); color:#fff; border:none;
                   padding:13px; border-radius:var(--rayon-sm); font-size:14px;
                   font-weight:700; cursor:pointer; text-transform:uppercase;
                   letter-spacing:.5px; margin-top:4px; transition:.15s; }
    .btn-envoyer:hover { background:var(--orange-hover); }
    .carte-coords { background:#1e1408; border:1px solid var(--orange-bord); border-radius:var(--rayon-lg); overflow:hidden; }
    .carte-coords-entete { background:var(--orange); padding:14px 20px; }
    .carte-coords-entete h3 { font-size:15px; font-weight:700; color:#fff; }
    .carte-coords-corps { padding:20px; }
    .coord-item { display:flex; align-items:center; gap:14px; padding:12px 0; border-bottom:1px solid var(--bord-clair); }
    .coord-item:last-of-type { border-bottom:none; }
    .coord-icone { width:40px; height:40px; background:var(--orange-light); border-radius:50%;
                   display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
    .coord-texte { font-size:14px; font-weight:500; color:var(--texte-pri); }
    .btn-support { width:100%; background:var(--orange); color:#fff; border:none;
                   padding:11px; border-radius:var(--rayon-sm); font-size:13px;
                   font-weight:700; text-transform:uppercase; letter-spacing:.5px;
                   cursor:pointer; margin-top:16px; transition:.15s; }
    .btn-support:hover { background:var(--orange-hover); }
    @media(max-width:768px){.grille-contact{grid-template-columns:1fr}.rangee-champs{grid-template-columns:1fr}}
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>

<div class="hero-page">
  <h1>Nous Contacter</h1>
  <p>N'hésitez pas à nous écrire ou nous appeler.</p>
  <div class="diviseur"></div>
</div>

<section class="section-contact">
  <div class="conteneur">
    <?php if ($succes ?? false): ?>
    <div class="alerte alerte-succes" style="max-width:680px;margin:0 auto 20px;">✅ Votre message a bien été envoyé ! Nous vous répondrons dans les plus brefs délais.</div>
    <?php endif; ?>
    <?php if (!empty($erreurs ?? [])): ?>
    <div class="alerte alerte-erreur" style="max-width:680px;margin:0 auto 20px;">
      <?php foreach ($erreurs as $e): ?><div>⚠️ <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="grille-contact">
      <div class="carte-formulaire">
        <h2 style="font-size:18px;font-weight:700;color:#fff;margin-bottom:20px;">Envoyer un message</h2>
        <form method="POST" action="<?= BASE_URL ?>/contact" novalidate>
          <div class="rangee-champs">
            <div class="form-groupe">
              <label class="form-libelle" for="nom">Votre Nom</label>
              <input type="text" id="nom" name="nom" class="form-control" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
            <div class="form-groupe">
              <label class="form-libelle" for="email">Votre Email</label>
              <input type="email" id="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
          </div>
          <div class="form-groupe" style="margin-top:14px;">
            <label class="form-libelle" for="sujet">Sujet</label>
            <input type="text" id="sujet" name="sujet" class="form-control" required value="<?= htmlspecialchars($_POST['sujet'] ?? '') ?>">
          </div>
          <div class="form-groupe" style="margin-top:14px;">
            <label class="form-libelle" for="message">Votre Message</label>
            <textarea id="message" name="message" class="form-control" rows="7" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn-envoyer">ENVOYER MON MESSAGE</button>
        </form>
      </div>

      <div class="carte-coords">
        <div class="carte-coords-entete"><h3>Nos Coordonnées</h3></div>
        <div class="carte-coords-corps">
          <div class="coord-item"><div class="coord-icone">📞</div><div class="coord-texte">+229 97 00 00 00</div></div>
          <div class="coord-item"><div class="coord-icone">📧</div><div class="coord-texte">contact@pouletchic.com</div></div>
          <div class="coord-item"><div class="coord-icone">⏰</div><div class="coord-texte">Lun – Dim : 17h – 23h</div></div>
          <div class="coord-item"><div class="coord-icone">📍</div><div class="coord-texte">Cotonou, Bénin</div></div>
          <button class="btn-support">SUPPORT CLIENT 24/7</button>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer_client.php'; ?>
<script>function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}</script>
</body>
</html>
