<?php
$user = $_SESSION['utilisateur'] ?? null;
?>
<nav class="navbar-client" role="navigation" aria-label="Navigation livreur">
  <div class="conteneur nav-interne">
    <a href="<?= BASE_URL ?>/livreur/mes-livraisons" class="nav-logo" aria-label="Poulet Chic – Livreur">
      <div class="logo-boite"><img src="<?= BASE_URL ?>/assets/images/logo11.png" alt="Poulet Chic"></div>
      <div class="logo-texte">
        <strong>Poulet Chic</strong>
        <span>Livreur</span>
      </div>
    </a>
    <div class="nav-liens" id="navLiens">
      <a href="<?= BASE_URL ?>/livreur/mes-livraisons" class="nav-lien <?= ($page_active??'')==='livraisons'?'actif':'' ?>">🚚 Mes livraisons</a>
    </div>
    <div class="nav-droite">
      <?php if ($user): ?>
      <div style="position:relative" id="menuCompteWrap">
        <button onclick="basculerMenuCompte()" style="display:flex;align-items:center;gap:6px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:var(--rayon-sm);padding:5px 10px;cursor:pointer;color:#fff;font-size:13px">
          <div style="width:24px;height:24px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700"><?= strtoupper(substr($user['prenom']??'L',0,1)) ?></div>
          <span><?= htmlspecialchars($user['prenom']??'') ?></span>
        </button>
        <div id="menuCompte" style="display:none;position:absolute;right:0;top:40px;background:#1e1408;border:1px solid rgba(255,255,255,.1);border-radius:var(--rayon);min-width:160px;z-index:250;box-shadow:0 8px 30px rgba(0,0,0,.6);overflow:hidden">
          <a href="<?= BASE_URL ?>/deconnexion" style="display:block;padding:10px 16px;font-size:13px;color:var(--rouge)">🚪 Déconnexion</a>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <button class="nav-burger" onclick="basculerMenuMobile()" aria-label="Menu" aria-controls="menuMobile">☰</button>
  </div>
</nav>
<div class="menu-mobile" id="menuMobile" aria-hidden="true">
  <a href="<?= BASE_URL ?>/livreur/mes-livraisons">🚚 Mes livraisons</a>
  <a href="<?= BASE_URL ?>/deconnexion" style="color:var(--rouge)">🚪 Déconnexion</a>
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
function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}
</script>
