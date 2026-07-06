<?php $page_active = ''; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .section-compte{padding:36px 0 52px}
    .grille-compte{display:grid;grid-template-columns:260px 1fr;gap:20px}
    .sidebar-compte{background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:24px;height:fit-content}
    .avatar-compte{width:72px;height:72px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;color:#fff;margin:0 auto 16px}
    .nom-compte{font-size:16px;font-weight:700;color:#fff;text-align:center}
    .role-compte{font-size:12px;color:var(--texte-att);text-align:center;margin-bottom:20px}
    .menu-compte{list-style:none}
    .menu-compte a{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:var(--rayon-sm);color:var(--texte-sec);font-size:13px;transition:.15s;text-decoration:none}
    .menu-compte a:hover{background:var(--orange-light);color:var(--orange)}
    .menu-compte a.actif{background:var(--orange-light);color:var(--orange);font-weight:600}
    .carte-info{background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:24px;margin-bottom:16px}
    .carte-info h3{font-size:15px;font-weight:700;color:#fff;margin-bottom:18px}
    .champ-lecture{padding:10px 0;border-bottom:1px solid var(--bord-clair);display:flex;justify-content:space-between}
    .champ-lecture:last-child{border-bottom:none}
    .cl-label{font-size:12px;color:var(--texte-att)}
    .cl-val{font-size:13px;color:#fff;font-weight:500}
    .pts-fidelite{background:linear-gradient(135deg,#c46a00,#e8850a);border-radius:var(--rayon-lg);padding:20px;text-align:center;color:#fff}
    .pts-val{font-size:40px;font-weight:900}
    .pts-label{font-size:13px;opacity:.85;margin-top:4px}
    @media(max-width:768px){.grille-compte{grid-template-columns:1fr}}
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>
<div class="hero-page">
  <h1>Mon compte</h1>
  <p>Gérez vos informations personnelles</p>
  <div class="diviseur"></div>
</div>
<section class="section-compte">
  <div class="conteneur">
    <div class="grille-compte">
      <div class="sidebar-compte">
        <div class="avatar-compte"><?= strtoupper(substr($utilisateur['prenom']??'U',0,1)) ?></div>
        <div class="nom-compte"><?= htmlspecialchars(($utilisateur['prenom']??'').' '.($utilisateur['nom']??'')) ?></div>
        <div class="role-compte">Client Poulet Chic</div>
        <ul class="menu-compte">
          <li><a href="<?= BASE_URL ?>/mon-compte" class="actif">👤 Mon profil</a></li>
          <li><a href="<?= BASE_URL ?>/mes-commandes">📦 Mes commandes</a></li>
          <li><a href="<?= BASE_URL ?>/avis">⭐ Mes avis</a></li>
          <li><a href="<?= BASE_URL ?>/grillades">🍗 Commander</a></li>
          <li><a href="<?= BASE_URL ?>/deconnexion" style="color:var(--rouge)">🚪 Déconnexion</a></li>
        </ul>
      </div>
      <div>
        <div class="carte-info">
          <h3>Informations personnelles</h3>
          <div class="champ-lecture"><span class="cl-label">Prénom</span><span class="cl-val"><?= htmlspecialchars($utilisateur['prenom']??'-') ?></span></div>
          <div class="champ-lecture"><span class="cl-label">Nom</span><span class="cl-val"><?= htmlspecialchars($utilisateur['nom']??'-') ?></span></div>
          <div class="champ-lecture"><span class="cl-label">Email</span><span class="cl-val"><?= htmlspecialchars($utilisateur['email']??'-') ?></span></div>
          <div class="champ-lecture"><span class="cl-label">Téléphone</span><span class="cl-val"><?= htmlspecialchars($utilisateur['telephone']??'Non renseigné') ?></span></div>
          <div class="champ-lecture"><span class="cl-label">Membre depuis</span><span class="cl-val"><?= !empty($utilisateur['date_inscription']) ? date('d/m/Y', strtotime($utilisateur['date_inscription'])) : '-' ?></span></div>
        </div>
        <div class="pts-fidelite">
          <div class="pts-val"><?= number_format($utilisateur['points_fidelite']??0) ?></div>
          <div class="pts-label">🏆 Points de fidélité accumulés</div>
          <div style="font-size:12px;margin-top:8px;opacity:.75">1 point = 100 FCFA de commande · Prochaine récompense à 500 pts</div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer_client.php'; ?>
<script>function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}</script>
</body></html>
