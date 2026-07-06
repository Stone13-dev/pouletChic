<?php
$page_courante = $page_courante ?? '';
?>
<nav class="admin-navbar">
  <a href="<?= BASE_URL ?>/admin/dashboard" class="admin-nav-logo">
    <div class="admin-logo-boite"><img src="<?= BASE_URL ?>/assets/images/logo11.png" alt="Poulet Chic"></div>
    <div class="admin-logo-texte">
      <strong>POULET CHIC</strong>
      <span>ADMINISTRATION</span>
    </div>
  </a>

  <div class="admin-nav-liens">
    <a href="<?= BASE_URL ?>/admin/dashboard"    class="admin-nav-lien <?= $page_courante==='dashboard'    ? 'actif' : '' ?>">📊 Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/produits"     class="admin-nav-lien <?= $page_courante==='produits'     ? 'actif' : '' ?>">🍗 Produits</a>
    <a href="<?= BASE_URL ?>/admin/commandes"    class="admin-nav-lien <?= $page_courante==='commandes'    ? 'actif' : '' ?>">
      📦 Commandes <span class="badge-nav" id="badge-commandes">12</span>
    </a>
    <a href="<?= BASE_URL ?>/admin/livraisons"   class="admin-nav-lien <?= $page_courante==='livraisons'   ? 'actif' : '' ?>">🚚 Livraisons</a>
    <a href="<?= BASE_URL ?>/admin/utilisateurs?role=livreur" class="admin-nav-lien <?= ($page_courante==='utilisateurs' && ($_GET['role']??'')==='livreur') ? 'actif' : '' ?>">🛵 Livreurs</a>
    <a href="<?= BASE_URL ?>/admin/utilisateurs" class="admin-nav-lien <?= $page_courante==='utilisateurs' && (($_GET['role']??'')!=='livreur') ? 'actif' : '' ?>">
      👥 Utilisateurs <span class="badge-nav badge-gris" id="badge-utilisateurs">248</span>
    </a>
    <a href="<?= BASE_URL ?>/admin/avis"         class="admin-nav-lien <?= $page_courante==='avis'         ? 'actif' : '' ?>">⭐ Avis</a>
  </div>

  <div class="admin-nav-droite">
    <input type="text" class="admin-recherche" placeholder="Rechercher..." id="rechercheGlobale">
    <div class="admin-utilisateur" onclick="basculerMenuUtilisateur()">
      <div class="av-utilisateur"><?= strtoupper(substr($_SESSION['utilisateur']['prenom'] ?? 'A', 0, 1)) ?></div>
      <div class="info-utilisateur">
        <strong><?= htmlspecialchars($_SESSION['utilisateur']['prenom'] ?? 'Admin') ?></strong>
        <span><?= strtoupper($_SESSION['utilisateur']['role'] ?? 'GÉRANT') ?></span>
      </div>
    </div>
    <div class="menu-utilisateur" id="menuUtilisateur">
      <a href="<?= BASE_URL ?>/accueil" class="item-menu-util">← Voir le site</a>
      <a href="<?= BASE_URL ?>/deconnexion" class="item-menu-util deconnexion">Déconnexion</a>
    </div>
  </div>
</nav>
<script>
function basculerMenuUtilisateur(){
  document.getElementById('menuUtilisateur').classList.toggle('ouvert');
}
document.addEventListener('click', e => {
  const m = document.getElementById('menuUtilisateur');
  if (m && !e.target.closest('.admin-utilisateur') && !e.target.closest('.menu-utilisateur')) m.classList.remove('ouvert');
});
</script>
