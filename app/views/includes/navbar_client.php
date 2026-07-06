<?php
$nb_panier = $_SESSION['panier_count'] ?? 0;
$user = $_SESSION['utilisateur'] ?? null;
?>
<nav class="navbar-client" role="navigation" aria-label="Navigation principale">
  <div class="conteneur nav-interne">
    <a href="<?= BASE_URL ?>/accueil" class="nav-logo" aria-label="Poulet Chic – Accueil">
      <div class="logo-boite"><img src="<?= BASE_URL ?>/assets/images/logo11.png" alt="Poulet Chic"></div>
      <div class="logo-texte">
        <strong>POULET CHIC</strong>
        <span>Grillades & Livraison</span>
      </div>
    </a>
    <div class="nav-liens" id="navLiens">
      <a href="<?= BASE_URL ?>/accueil"      class="nav-lien <?= ($page_active??'')==='accueil'   ?'actif':'' ?>">Accueil</a>
      <a href="<?= BASE_URL ?>/grillades"    class="nav-lien <?= ($page_active??'')==='grillades' ?'actif':'' ?>">Menu</a>
      <?php if ($user): ?>
      <a href="<?= BASE_URL ?>/suivi"        class="nav-lien">Suivi</a>
      <?php endif; ?>
      <a href="<?= BASE_URL ?>/avis"         class="nav-lien">Avis ⭐</a>
      <a href="<?= BASE_URL ?>/contact"      class="nav-lien <?= ($page_active??'')==='contact'   ?'actif':'' ?>">Contact</a>
    </div>
    <div class="nav-droite">
      <!-- Bouton appel rapide -->
      <a href="tel:+22997000000" class="btn btn-contour btn-sm" title="Nous appeler" style="padding:6px 10px">📞</a>
      <!-- WhatsApp -->
      <a href="https://wa.me/22997000000" target="_blank" class="btn btn-contour btn-sm" title="WhatsApp" style="padding:6px 10px;background:#25D366;border-color:#25D366"><svg viewBox="0 0 24 24" width="18" height="18" fill="#fff" style="display:block"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></a>
      <?php if ($user): ?>
        <!-- Panier -->
        <a href="<?= BASE_URL ?>/commande" class="btn btn-contour btn-sm">
          🛒<?php if ($nb_panier > 0): ?> <span class="compteur-panier"><?= $nb_panier ?></span><?php endif; ?>
        </a>
        <!-- Menu compte -->
        <div style="position:relative" id="menuCompteWrap">
          <button onclick="basculerMenuCompte()" style="display:flex;align-items:center;gap:6px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:var(--rayon-sm);padding:5px 10px;cursor:pointer;color:#fff;font-size:13px">
            <div style="width:24px;height:24px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700"><?= strtoupper(substr($user['prenom']??'U',0,1)) ?></div>
            <span><?= htmlspecialchars($user['prenom']??'') ?></span>
          </button>
          <div id="menuCompte" style="display:none;position:absolute;right:0;top:40px;background:#1e1408;border:1px solid rgba(255,255,255,.1);border-radius:var(--rayon);min-width:160px;z-index:250;box-shadow:0 8px 30px rgba(0,0,0,.6);overflow:hidden">
            <a href="<?= BASE_URL ?>/mon-compte"   style="display:block;padding:10px 16px;font-size:13px;color:var(--texte-pri);border-bottom:1px solid rgba(255,255,255,.06)">👤 Mon compte</a>
            <a href="<?= BASE_URL ?>/mes-commandes" style="display:block;padding:10px 16px;font-size:13px;color:var(--texte-pri);border-bottom:1px solid rgba(255,255,255,.06)">📦 Mes commandes</a>
            <?php if (in_array($user['role']??'',['admin','gerant'])): ?>
            <a href="<?= BASE_URL ?>/admin/dashboard" style="display:block;padding:10px 16px;font-size:13px;color:var(--orange);border-bottom:1px solid rgba(255,255,255,.06)">⚙️ Administration</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/deconnexion" style="display:block;padding:10px 16px;font-size:13px;color:var(--rouge)">🚪 Déconnexion</a>
          </div>
        </div>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/connexion"    class="btn btn-contour btn-sm">Connexion</a>
        <a href="<?= BASE_URL ?>/inscription"  class="btn btn-contour btn-sm">S'inscrire</a>
        <a href="<?= BASE_URL ?>/commande"     class="btn btn-orange btn-sm">
          🛒 Commander<?php if ($nb_panier > 0): ?> <span class="compteur-panier"><?= $nb_panier ?></span><?php endif; ?>
        </a>
      <?php endif; ?>
    </div>
    <button class="nav-burger" onclick="basculerMenuMobile()" aria-label="Menu" aria-controls="menuMobile">☰</button>
  </div>
</nav>
<div class="menu-mobile" id="menuMobile" aria-hidden="true">
  <a href="<?= BASE_URL ?>/accueil">🏠 Accueil</a>
  <a href="<?= BASE_URL ?>/grillades">🍗 Menu</a>
  <?php if ($user): ?>
  <a href="<?= BASE_URL ?>/suivi">📍 Suivi commande</a>
  <?php endif; ?>
  <a href="<?= BASE_URL ?>/avis">⭐ Avis clients</a>
  <a href="<?= BASE_URL ?>/contact">✉️ Contact</a>
  <?php if ($user): ?>
  <a href="<?= BASE_URL ?>/mon-compte">👤 Mon compte</a>
  <a href="<?= BASE_URL ?>/mes-commandes">📦 Mes commandes</a>
  <a href="<?= BASE_URL ?>/deconnexion" style="color:var(--rouge)">🚪 Déconnexion</a>
  <?php else: ?>
  <a href="<?= BASE_URL ?>/connexion">🔐 Connexion</a>
  <a href="<?= BASE_URL ?>/inscription">✨ S'inscrire</a>
  <?php endif; ?>
  <a href="tel:+22997000000" style="color:var(--orange)">📞 Appeler</a>
  <a href="https://wa.me/22997000000" style="color:#25D366" target="_blank"><svg viewBox="0 0 24 24" width="16" height="16" fill="#25D366" style="vertical-align:middle;margin-right:4px"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>WhatsApp</a>
</div>
<script>
function basculerMenuCompte(){
  const m=document.getElementById('menuCompte');
  m.style.display=m.style.display==='none'?'block':'none';
}
document.addEventListener('click',function(e){
  const w=document.getElementById('menuCompteWrap');
  const m=document.getElementById('menuCompte');
  if(m&&w&&!w.contains(e.target)) m.style.display='none';
});
</script>
