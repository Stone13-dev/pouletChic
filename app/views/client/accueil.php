<?php $page_active = 'accueil'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    body{background:#1a1008;color:#f3f0e8}
    .navbar-client{background:rgba(14,9,3,.95);border-bottom:1px solid rgba(255,255,255,.08);position:sticky;top:0;z-index:200;backdrop-filter:blur(10px)}
    /* HERO */
    .hero{position:relative;min-height:520px;display:flex;align-items:center;overflow:hidden}
    .hero-bg{position:absolute;inset:0;background-image:url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=1400&q=80');background-size:cover;background-position:center 40%;filter:brightness(.42)}
    .hero-bg::after{content:'';position:absolute;inset:0;background:linear-gradient(90deg,rgba(10,5,0,.88) 0%,rgba(10,5,0,.35) 65%,transparent 100%)}
    .hero-interieur{position:relative;z-index:2;display:grid;grid-template-columns:1fr 320px;gap:32px;align-items:center;padding:64px 0 60px;width:100%}
    .hero-accroche{display:inline-flex;align-items:center;gap:6px;background:rgba(232,133,10,.18);border:1px solid rgba(232,133,10,.4);border-radius:20px;padding:4px 14px;font-size:12px;color:#f0a030;margin-bottom:16px}
    .hero-h1{font-size:42px;font-weight:900;color:#fff;line-height:1.2;margin-bottom:12px;text-shadow:0 2px 12px rgba(0,0,0,.5)}
    .hero-h1 span{color:#f0a030}
    .hero-sous{font-size:15px;color:rgba(255,255,255,.75);line-height:1.7;margin-bottom:24px;max-width:420px}
    .rangee-mode{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:28px}
    .carte-mode{border:1px solid rgba(255,255,255,.15);background:rgba(255,255,255,.07);border-radius:12px;padding:14px 10px;min-height:110px;cursor:pointer;text-align:center;transition:.2s;backdrop-filter:blur(6px);position:relative;overflow:hidden}
    .carte-mode-img{position:absolute;inset:0;background-size:cover;background-position:center;opacity:.25;transition:.3s;border-radius:12px}
    .carte-mode:hover .carte-mode-img,.carte-mode.sel .carte-mode-img{opacity:.45}
    .carte-mode.sel,.carte-mode:hover{border-color:#f0a030;box-shadow:0 0 0 2px rgba(232,133,10,.3);background:rgba(232,133,10,.12)}
    .carte-mode-content{position:relative;z-index:2}
    .mc-icone{font-size:22px;display:block;margin-bottom:5px}
    .mc-libelle{font-size:13px;font-weight:700;color:#fff}
    .mc-sous{font-size:11px;color:rgba(255,255,255,.65);margin-top:2px}
    .hero-cta{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
    /* Panneau droite */
    .hero-droite{background:rgba(20,12,4,.85);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:20px;backdrop-filter:blur(12px)}
    .hr-titre{font-size:11px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:1px;margin-bottom:14px}
    .hr-titre span{color:#f0a030}
    .prod-pop{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08)}
    .prod-pop:last-child{border-bottom:none}
    .pp-img{width:52px;height:52px;border-radius:8px;flex-shrink:0;background-size:cover;background-position:center;background-color:#3a2010}
    .pp-nom{font-size:13px;font-weight:600;color:#fff}
    .pp-desc{font-size:11px;color:#aaa;margin-top:1px}
    .pp-droite{margin-left:auto;display:flex;flex-direction:column;align-items:flex-end;gap:5px}
    .pp-prix{font-size:13px;font-weight:700;color:#f0a030}
    .pp-ajouter{width:26px;height:26px;background:#f0a030;border:none;border-radius:50%;color:#fff;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.15s}
    .pp-ajouter:hover{background:#d47608;transform:scale(1.1)}
    /* SECTION MODES */
    .section-modes{background:#141008;padding:0 0 40px}
    .modes-grille{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;padding-top:32px}
    .mode-card{border:1px solid rgba(255,255,255,.1);border-radius:14px;overflow:hidden;background:#1e150a;transition:.2s;cursor:pointer}
    .mode-card:hover{border-color:rgba(232,133,10,.5);transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.4)}
    .mode-card-img{height:200px;background-size:cover;background-position:center;position:relative}
    .mode-card-img::after{content:'';position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.6) 0%,transparent 60%)}
    .mode-card-body{padding:14px 16px}
    .mode-card-titre{font-size:16px;font-weight:700;color:#fff;margin-bottom:4px}
    .mode-card-sous{font-size:12px;color:#aaa}
    .voir-menu-wrap{text-align:center;padding:28px 0 8px}
    .btn-voir-menu{background:#f0a030;color:#fff;border:none;padding:14px 40px;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;display:inline-block;transition:.15s}
    .btn-voir-menu:hover{background:#d47608}
    /* RÉASSURANCE */
    .reassurance{display:grid;grid-template-columns:repeat(4,1fr);background:#1e150a;border-top:1px solid rgba(255,255,255,.07);border-bottom:1px solid rgba(255,255,255,.07)}
    .rea-item{display:flex;flex-direction:column;padding:20px 16px;border-right:1px solid rgba(255,255,255,.07)}
    .rea-item:last-child{border-right:none}
    .rea-img{width:100%;height:100px;border-radius:10px;background-size:cover;background-position:center;margin-bottom:8px;flex-shrink:0}
    .rea-titre{font-size:13px;font-weight:700;color:#fff}
    .rea-sous{font-size:11px;color:#aaa;margin-top:2px;line-height:1.4}
    /* PRODUITS VEDETTES */
    .section-produits{padding:44px 0;background:#1a1008}
    .en-tete-section{display:flex;align-items:baseline;justify-content:space-between;margin-bottom:22px}
    .en-tete-section h2{font-size:22px;font-weight:800;color:#fff}
    .en-tete-section a{font-size:13px;color:#f0a030}
    .grille-produits{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
    .carte-produit{border:1px solid rgba(255,255,255,.1);border-radius:14px;overflow:hidden;background:#1e1408;transition:.2s;cursor:pointer}
    .carte-produit:hover{box-shadow:0 6px 20px rgba(0,0,0,.5);border-color:rgba(232,133,10,.4);transform:translateY(-2px)}
    .prod-img{height:120px;background:#2a1a0a;display:flex;align-items:center;justify-content:center;font-size:48px;background-size:cover;background-position:center}
    .prod-corps{padding:14px}
    .prod-nom{font-size:14px;font-weight:600;color:#fff;margin-bottom:3px}
    .prod-desc{font-size:11px;color:#7a7060;margin-bottom:8px;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .prod-pied{display:flex;align-items:center;justify-content:space-between}
    .prod-prix{font-size:15px;font-weight:700;color:#f0a030}
    .prod-btn{width:28px;height:28px;background:#f0a030;border:none;border-radius:50%;color:#fff;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.15s}
    .prod-btn:hover{background:#d47608}
    .prod-btn:disabled{opacity:.3;cursor:default}
    /* AVIS */
    .section-avis{padding:44px 0;background:#160e06}
    .avis-grille{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
    .carte-avis{background:#1e1408;border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:20px}
    .av-entete{display:flex;gap:10px;align-items:center;margin-bottom:12px}
    .av-avatar{width:36px;height:36px;background:rgba(232,133,10,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#f0a030;font-size:14px;flex-shrink:0}
    .av-nom{font-size:13px;font-weight:600;color:#fff}
    .av-produit{font-size:11px;color:#7a7060}
    .av-etoiles{font-size:14px;margin-bottom:8px}
    .av-texte{font-size:12px;color:#b0a898;line-height:1.6}
    /* CTA CONTACT */
    .section-contact-cta{background:linear-gradient(135deg,#1e1008 0%,#2a1408 100%);padding:48px 0;border-top:1px solid rgba(255,255,255,.07)}
    .contact-cta-grille{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px}
    .contact-cta-carte{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:14px;padding:24px;text-align:center;transition:.2s}
    .contact-cta-carte:hover{border-color:var(--orange-bord);transform:translateY(-2px)}
    .cc-ico{font-size:36px;display:block;margin-bottom:12px}
    .cc-titre{font-size:15px;font-weight:700;color:#fff;margin-bottom:6px}
    .cc-sous{font-size:12px;color:#7a7060;margin-bottom:16px}
    /* MAPS */
    .section-maps{padding:0;background:#1a1008}
    .maps-wrapper{position:relative;overflow:hidden;border-top:1px solid rgba(255,255,255,.07)}
    .maps-overlay{position:absolute;top:20px;left:20px;background:rgba(14,9,3,.9);border:1px solid rgba(255,255,255,.12);border-radius:12px;padding:16px 20px;z-index:2;backdrop-filter:blur(8px)}
    .maps-overlay h3{font-size:15px;font-weight:700;color:#fff;margin-bottom:6px}
    .maps-overlay p{font-size:12px;color:#7a7060}
    /* BANNIERE */
    .banniere-cta{background:linear-gradient(135deg,#c46a00,#e8850a);padding:36px 0;text-align:center}
    .banniere-cta h2{font-size:24px;font-weight:800;color:#fff;margin-bottom:8px}
    .banniere-cta p{font-size:14px;color:rgba(255,255,255,.85);margin-bottom:20px}
    .btn-blanc{background:#fff;color:#c46a00;border:none;padding:12px 28px;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;transition:.15s;display:inline-block}
    .btn-blanc:hover{background:#fff3e0}
    /* FOOTER */
    .pied-site{background:#0e0903}
    @media(max-width:768px){
      .hero-interieur{grid-template-columns:1fr}.hero-droite{display:none}
      .modes-grille{grid-template-columns:1fr}.reassurance{grid-template-columns:1fr 1fr}
      .grille-produits{grid-template-columns:1fr 1fr}.hero-h1{font-size:30px}
      .avis-grille{grid-template-columns:1fr}.contact-cta-grille{grid-template-columns:1fr}
    }
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>

<!-- ══ HERO ══ -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="conteneur hero-interieur">
    <div>
      <div class="hero-accroche">🔥 Grillades fraîches chaque soir</div>
      <h1 class="hero-h1">La meilleure grillade,<br><span>livrée chez vous</span></h1>
      <p class="hero-sous">Poulet, lapin et viandes fraîches grillés à la braise. Livraison rapide à Cotonou. Mobile Money accepté.</p>
      <div class="rangee-mode">
        <div class="carte-mode sel" onclick="selMode(this,'livraison')">
          <div class="carte-mode-img" style="background-image:url('<?= BASE_URL ?>/assets/images/livraison.jpg')"></div>
          <div class="carte-mode-content"><span class="mc-icone">🚚</span><div class="mc-libelle">Livraison</div><div class="mc-sous">À domicile</div></div>
        </div>
        <div class="carte-mode" onclick="selMode(this,'emporter')">
          <div class="carte-mode-img" style="background-image:url('<?= BASE_URL ?>/assets/images/takeaway.jpg')"></div>
          <div class="carte-mode-content"><span class="mc-icone">📦</span><div class="mc-libelle">Takeaway</div><div class="mc-sous">Prêt en 20 min</div></div>
        </div>
        <div class="carte-mode" onclick="selMode(this,'surplace')">
          <div class="carte-mode-img" style="background-image:url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=300&q=70')"></div>
          <div class="carte-mode-content"><span class="mc-icone">🪑</span><div class="mc-libelle">Dine-in</div><div class="mc-sous">Table disponible</div></div>
        </div>
      </div>
      <div class="hero-cta">
        <a href="<?= BASE_URL ?>/grillades" class="btn btn-orange btn-lg">🍗 Voir le menu</a>
        <?php if (!empty($_SESSION['utilisateur'])): ?>
        <a href="<?= BASE_URL ?>/suivi" class="btn btn-contour btn-lg">📍 Suivre ma commande</a>
        <?php endif; ?>
      </div>
    </div>
    <!-- Populaires -->
    <div class="hero-droite">
      <div class="hr-titre">POPULAIRES <span>CETTE SEMAINE</span></div>
      <?php
      $imgs_pop=['https://images.unsplash.com/photo-1541614101331-1a5a3a194e92?w=120&q=70','https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=120&q=70','https://images.unsplash.com/photo-1598103442097-8b74394b95c3?w=120&q=70'];
      foreach ($produits_populaires as $i => $p): ?>
      <div class="prod-pop">
        <div class="pp-img" style="background-image:url('<?= !empty($p['photo_url'])?htmlspecialchars($p['photo_url']):$imgs_pop[$i%3] ?>')"></div>
        <div><div class="pp-nom"><?= htmlspecialchars($p['nom']) ?></div><div class="pp-desc"><?= htmlspecialchars($p['categorie']) ?></div></div>
        <div class="pp-droite">
          <div class="pp-prix"><?= number_format($p['prix'],0,',',' ') ?> FCFA</div>
          <button class="pp-ajouter" onclick="ajouterAuPanier(<?= (int)$p['id'] ?>)">+</button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ MODES ══ -->
<section class="section-modes">
  <div class="conteneur">
    <div class="modes-grille">
      <div class="mode-card" onclick="location.href='<?= BASE_URL ?>/grillades'">
        <div class="mode-card-img" style="background-image:url('<?= BASE_URL ?>/assets/images/livraison.jpg')"></div>
        <div class="mode-card-body"><div class="mode-card-titre">Livraison</div><div class="mode-card-sous">Grillades livrées à domicile</div></div>
      </div>
      <div class="mode-card" onclick="location.href='<?= BASE_URL ?>/grillades'">
        <div class="mode-card-img" style="background-image:url('<?= BASE_URL ?>/assets/images/takeaway.jpg')"></div>
        <div class="mode-card-body"><div class="mode-card-titre">Takeaway</div><div class="mode-card-sous">Commandez et emportez</div></div>
      </div>
      <div class="mode-card" onclick="location.href='<?= BASE_URL ?>/grillades'">
        <div class="mode-card-img" style="background-image:url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=75')"></div>
        <div class="mode-card-body"><div class="mode-card-titre">Dine-in</div><div class="mode-card-sous">Savourez sur place</div></div>
      </div>
    </div>
    <div class="voir-menu-wrap">
      <a href="<?= BASE_URL ?>/grillades" class="btn-voir-menu">Voir le menu complet</a>
    </div>
  </div>
</section>

<!-- ══ RÉASSURANCE ══ -->
<div class="reassurance">
  <?php foreach([
    ['https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=70','Livraison Rapide','30 à 45 min à Cotonou'],
    ['https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&q=70','Mobile Money','MTN MoMo & Moov acceptés'],
    ['https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=400&q=70','Daily Grill','Grillades fraîches chaque soir'],
    ['https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&q=70','Personnalisable','Cuisson & accompagnement au choix'],
  ] as [$img,$t,$s]): ?>
  <div class="rea-item">
    <div class="rea-img" style="background-image:url('<?= $img ?>')"></div>
    <div class="rea-titre"><?= $t ?></div>
    <div class="rea-sous"><?= $s ?></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- ══ PRODUITS VEDETTES ══ -->
<section class="section-produits">
  <div class="conteneur">
    <div class="en-tete-section">
      <div><h2>Nos grillades</h2><p style="font-size:13px;color:#7a7060;margin-top:2px">Sélection du moment</p></div>
      <a href="<?= BASE_URL ?>/grillades">Voir tout le menu →</a>
    </div>
    <div class="grille-produits">
      <?php foreach ($produits_vedettes as $v): ?>
      <div class="carte-produit" onclick="window.location='<?= BASE_URL ?>/grillades'">
        <div class="prod-img" style="<?= !empty($v['photo_url'])?"background-image:url('".htmlspecialchars($v['photo_url'])."')" :'' ?>">
          <?= empty($v['photo_url']) ? ($v['icone']??'🍗') : '' ?>
        </div>
        <div class="prod-corps">
          <span class="badge <?= $v['disponible']?'badge-vert':'badge-rouge' ?>" style="margin-bottom:6px"><?= $v['disponible']?'Disponible':'Épuisé' ?></span>
          <div class="prod-nom"><?= htmlspecialchars($v['nom']) ?></div>
          <div class="prod-desc"><?= htmlspecialchars($v['description']??'Grillade fraîche préparée à la braise.') ?></div>
          <div class="prod-pied">
            <span class="prod-prix"><?= number_format($v['prix'],0,',',' ') ?> FCFA</span>
            <button class="prod-btn" <?= !$v['disponible']?'disabled':'' ?> onclick="event.stopPropagation();ajouterAuPanier(<?= (int)$v['id'] ?>)">+</button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ AVIS CLIENTS ══ -->
<?php if (!empty($avis_recents)): ?>
<section class="section-avis">
  <div class="conteneur">
    <div class="en-tete-section">
      <div><h2>Ce que disent nos clients</h2><p style="font-size:13px;color:#7a7060;margin-top:2px">Avis vérifiés</p></div>
      <a href="<?= BASE_URL ?>/avis" style="font-size:13px;color:#f0a030">Voir tous les avis →</a>
    </div>
    <div class="avis-grille">
      <?php foreach ($avis_recents as $a): ?>
      <div class="carte-avis">
        <div class="av-entete">
          <div class="av-avatar"><?= strtoupper(substr($a['nom_client']??'?',0,1)) ?></div>
          <div><div class="av-nom"><?= htmlspecialchars($a['nom_client']??'Client') ?></div><div class="av-produit"><?= htmlspecialchars($a['nom_produit']??'') ?></div></div>
        </div>
        <div class="av-etoiles"><?= str_repeat('⭐',(int)$a['note']) ?><?= str_repeat('☆',5-(int)$a['note']) ?></div>
        <div class="av-texte"><?= htmlspecialchars($a['commentaire']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:24px">
      <a href="<?= BASE_URL ?>/avis" class="btn btn-contour btn-lg">⭐ Laisser un avis</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ══ CONTACT CTA (Appel, WhatsApp, Maps) ══ -->
<section class="section-contact-cta">
  <div class="conteneur">
    <div style="text-align:center;margin-bottom:32px">
      <h2 style="font-size:24px;font-weight:800;color:#fff">Besoin d'aide ? On est là.</h2>
      <p style="font-size:14px;color:#7a7060;margin-top:6px">Contactez-nous via le moyen qui vous convient</p>
    </div>
    <div class="contact-cta-grille">
      <a href="tel:+22997000000" class="contact-cta-carte" style="text-decoration:none">
        <span class="cc-ico">📞</span>
        <div class="cc-titre">Nous appeler</div>
        <div class="cc-sous">+229 97 00 00 00<br>Lun–Dim · 17h–23h</div>
        <div style="background:var(--orange);color:#fff;padding:10px 20px;border-radius:8px;font-weight:700;font-size:13px;display:inline-block">Appeler maintenant</div>
      </a>
      <a href="https://wa.me/22997000000?text=Bonjour%2C%20je%20voudrais%20commander%20chez%20Poulet%20Chic%20%F0%9F%8D%97" target="_blank" class="contact-cta-carte" style="text-decoration:none">
        <span class="cc-ico"><svg viewBox="0 0 24 24" width="28" height="28" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></span>
        <div class="cc-titre">WhatsApp</div>
        <div class="cc-sous">Commandez ou posez vos questions directement sur WhatsApp</div>
        <div style="background:#25D366;color:#fff;padding:10px 20px;border-radius:8px;font-weight:700;font-size:13px;display:inline-block">Ouvrir WhatsApp</div>
      </a>
      <a href="https://www.google.com/maps/search/Poulet+Chic+Cotonou+Benin" target="_blank" class="contact-cta-carte" style="text-decoration:none">
        <span class="cc-ico">📍</span>
        <div class="cc-titre">Nous trouver</div>
        <div class="cc-sous">Cotonou, Bénin<br>Voir notre adresse sur Maps</div>
        <div style="background:#4285F4;color:#fff;padding:10px 20px;border-radius:8px;font-weight:700;font-size:13px;display:inline-block">Google Maps</div>
      </a>
    </div>
  </div>
</section>

<!-- ══ BANNIÈRE CTA ══ -->
<div class="banniere-cta">
  <h2>Prêt à commander ?</h2>
  <p>Découvrez notre carte complète et personnalisez votre grillade idéale</p>
  <a href="<?= BASE_URL ?>/grillades"><button class="btn-blanc">Voir la carte complète →</button></a>
</div>

<?php include __DIR__ . '/../includes/footer_client.php'; ?>
<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
<script>
function selMode(el,mode){document.querySelectorAll('.carte-mode').forEach(c=>c.classList.remove('sel'));el.classList.add('sel');sessionStorage.setItem('mode',mode);}
function ajouterAuPanier(id){
  fetch(BASE_URL+'/api/panier',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'ajouter',id_produit:id,quantite:1})})
  .then(r=>r.json()).then(d=>{
    afficherNotif('✅ Ajouté au panier !');
    document.querySelectorAll('.compteur-panier').forEach(el=>{el.textContent=d.total_quantite;el.style.display=d.total_quantite>0?'':'none';});
  }).catch(()=>afficherNotif('✅ Ajouté au panier !'));
}
function afficherNotif(msg){
  const n=document.createElement('div');
  n.style.cssText='position:fixed;bottom:24px;right:24px;background:#1a1a1a;color:#fff;padding:12px 20px;border-radius:10px;font-size:13px;z-index:999;border:1px solid rgba(232,133,10,.4)';
  n.textContent=msg;document.body.appendChild(n);setTimeout(()=>n.remove(),2500);
}
function basculerMenuMobile(){const m=document.getElementById('menuMobile');const o=m.classList.toggle('ouvert');m.setAttribute('aria-hidden',!o);}
</script>
</body></html>
