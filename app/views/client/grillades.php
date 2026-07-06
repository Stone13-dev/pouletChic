<?php $page_active = 'grillades'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .section-catalogue{padding:36px 0 52px}
    .barre-recherche{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:24px;align-items:center}
    .input-rech{flex:1;min-width:200px;padding:9px 14px;background:rgba(255,255,255,.07);border:1px solid var(--bord);border-radius:var(--rayon-sm);color:#fff;font-size:13px;outline:none}
    .input-rech:focus{border-color:var(--orange)}
    .filtre-cat{padding:7px 16px;border-radius:20px;border:1px solid var(--bord);background:rgba(255,255,255,.05);color:var(--texte-sec);font-size:12px;cursor:pointer;transition:.15s;white-space:nowrap}
    .filtre-cat.actif,.filtre-cat:hover{background:var(--orange-light);color:var(--orange);border-color:var(--orange-bord)}
    .titre-cat{font-size:16px;font-weight:800;color:var(--orange);margin:32px 0 14px;display:flex;align-items:center;gap:10px;text-transform:uppercase;letter-spacing:.5px}
    .titre-cat::after{content:'';flex:1;height:1px;background:var(--orange-bord)}
    .grille-cat{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
    .carte-prod{border:1px solid var(--bord);border-radius:var(--rayon-lg);overflow:hidden;background:#1e1408;transition:.2s;cursor:pointer}
    .carte-prod:hover{box-shadow:0 6px 24px rgba(0,0,0,.5);border-color:var(--orange-bord);transform:translateY(-2px)}
    .carte-prod.epuise{opacity:.55}
    /* Photo produit */
    .prod-photo{height:160px;background:#2a1608;display:flex;align-items:center;justify-content:center;font-size:52px;background-size:cover;background-position:center;position:relative}
    .prod-badge-photo{position:absolute;top:10px;right:10px}
    /* Corps */
    .prod-corps{padding:14px}
    .prod-nom{font-size:14px;font-weight:700;color:#fff;margin-bottom:2px}
    .prod-desc{font-size:11px;color:var(--texte-att);margin-bottom:8px;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .prod-stars{font-size:12px;margin-bottom:8px;color:#f0a030}
    .prod-options{font-size:11px;color:var(--texte-sec);margin-bottom:10px}
    .prod-pied{display:flex;align-items:center;justify-content:space-between}
    .prod-prix{font-size:15px;font-weight:700;color:var(--orange)}
    .prod-btn{width:30px;height:30px;background:var(--orange);border:none;border-radius:50%;color:#fff;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.15s;flex-shrink:0}
    .prod-btn:hover{background:var(--orange-hover);transform:scale(1.1)}
    .prod-btn:disabled{opacity:.3;cursor:default;transform:none}
    /* Modal perso */
    .fond-modal{position:fixed;inset:0;background:rgba(0,0,0,.77);z-index:400;display:none;align-items:center;justify-content:center}
    .fond-modal.ouvert{display:flex}
    .modal-perso{background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);width:520px;max-width:95vw;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.7)}
    .mp-entete{padding:18px 20px;border-bottom:1px solid var(--bord);display:flex;gap:14px;align-items:center}
    .mp-photo{width:70px;height:70px;background:var(--orange-light);border-radius:var(--rayon);display:flex;align-items:center;justify-content:center;font-size:34px;flex-shrink:0;background-size:cover;background-position:center}
    .mp-nom{font-size:18px;font-weight:700;color:#fff}
    .mp-prix{font-size:20px;font-weight:800;color:var(--orange);margin-top:4px}
    .mp-fermer{margin-left:auto;background:none;border:none;font-size:22px;cursor:pointer;color:var(--texte-sec);line-height:1}
    .mp-corps{padding:18px 20px}
    .mp-desc{font-size:13px;color:var(--texte-sec);line-height:1.6;margin-bottom:16px;padding:10px 12px;background:rgba(255,255,255,.04);border-radius:var(--rayon-sm)}
    .sect-opt{margin-bottom:18px}
    .sect-opt h4{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--texte-sec);margin-bottom:10px}
    .chips-opt{display:flex;gap:8px;flex-wrap:wrap}
    .chip-opt{border:1px solid var(--bord);border-radius:20px;padding:7px 16px;font-size:13px;cursor:pointer;background:rgba(255,255,255,.05);color:var(--texte-pri);transition:.15s}
    .chip-opt:hover{border-color:var(--orange);color:var(--orange)}
    .chip-opt.sel{border-color:var(--orange);background:var(--orange-light);color:var(--orange);font-weight:600}
    .ctrl-qte-wrap{display:flex;align-items:center;justify-content:space-between;background:rgba(255,255,255,.05);border-radius:var(--rayon-sm);padding:12px 16px;margin-bottom:14px;border:1px solid var(--bord)}
    .ctrl-qte{display:flex;align-items:center;gap:14px}
    .btn-qte{width:32px;height:32px;border:1px solid var(--bord);background:rgba(255,255,255,.07);border-radius:50%;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--texte-pri);transition:.15s}
    .btn-qte:hover{border-color:var(--orange);color:var(--orange)}
    .val-qte{font-size:16px;font-weight:700;min-width:24px;text-align:center;color:#fff}
    .mp-pied{padding:14px 20px;border-top:1px solid var(--bord);display:flex;gap:10px;align-items:center;justify-content:space-between}
    .apercu-tot{font-size:15px;font-weight:700;color:#fff}
    .apercu-tot span{color:var(--orange)}
    @media(max-width:900px){.grille-cat{grid-template-columns:1fr 1fr}}
    @media(max-width:500px){.grille-cat{grid-template-columns:1fr}}
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>

<div class="hero-page">
  <h1>Notre Carte Complète</h1>
  <p>Grillades fraîches · Personnalisables · Livrées chez vous</p>
  <div class="diviseur"></div>
</div>

<section class="section-catalogue">
  <div class="conteneur">
    <div class="barre-recherche">
      <input class="input-rech" type="text" id="rechMenu" placeholder="🔍 Rechercher un plat...">
      <div class="filtre-cat actif" data-cat="" onclick="filtrerCat(this)">Tout</div>
      <?php foreach (array_keys($produits_par_categorie) as $cat): ?>
      <div class="filtre-cat" data-cat="<?= htmlspecialchars($cat) ?>" onclick="filtrerCat(this)"><?= htmlspecialchars($cat) ?></div>
      <?php endforeach; ?>
    </div>

    <?php if (empty($produits_par_categorie)): ?>
    <div style="text-align:center;padding:60px;color:var(--texte-sec)"><div style="font-size:48px;margin-bottom:12px">🍗</div><div>Menu momentanément indisponible.</div></div>
    <?php else: ?>
    <?php foreach ($produits_par_categorie as $categorie => $produits): ?>
    <div class="bloc-cat" data-cat="<?= htmlspecialchars($categorie) ?>">
      <div class="titre-cat"><?= htmlspecialchars(strtoupper($categorie)) ?></div>
      <div class="grille-cat">
        <?php foreach ($produits as $p):
          $dispo = (bool)$p['disponible'];
        ?>
        <div class="carte-prod <?= !$dispo?'epuise':'' ?>">
          <!-- Photo -->
          <div class="prod-photo" style="<?= !empty($p['photo_url'])?"background-image:url('".htmlspecialchars($p['photo_url'])."')" :'' ?>">
            <?= empty($p['photo_url']) ? htmlspecialchars($p['icone']??'🍗') : '' ?>
            <div class="prod-badge-photo">
              <span class="badge <?= $dispo?'badge-vert':'badge-rouge' ?>"><?= $dispo?'Dispo':'Épuisé' ?></span>
            </div>
          </div>
          <div class="prod-corps">
            <div class="prod-nom"><?= htmlspecialchars($p['nom']) ?></div>
            <?php if (!empty($p['description'])): ?>
            <div class="prod-desc"><?= htmlspecialchars($p['description']) ?></div>
            <?php endif; ?>
            <div class="prod-stars">⭐⭐⭐⭐⭐ <span style="font-size:11px;color:var(--texte-att)">(avis clients)</span></div>
            <div class="prod-options">✂️ Cuisson · Découpe · Accompagnement</div>
            <div class="prod-pied">
              <span class="prod-prix"><?= number_format($p['prix'],0,',',' ') ?> FCFA</span>
              <button class="prod-btn" <?= !$dispo?'disabled':'' ?>
                onclick="ouvrirPerso(<?= (int)$p['id'] ?>,'<?= htmlspecialchars($p['nom'],ENT_QUOTES) ?>',<?= (int)$p['prix'] ?>,'<?= htmlspecialchars($p['icone']??'🍗',ENT_QUOTES) ?>','<?= htmlspecialchars($p['photo_url']??'',ENT_QUOTES) ?>','<?= htmlspecialchars($p['description']??'',ENT_QUOTES) ?>')">
                <?= $dispo?'+':'✕' ?>
              </button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<!-- MODAL PERSONNALISATION -->
<div class="fond-modal" id="fondModal" onclick="if(event.target===this)fermerModal()">
  <div class="modal-perso">
    <div class="mp-entete">
      <div class="mp-photo" id="mPhoto">🍗</div>
      <div><div class="mp-nom" id="mNom">Produit</div><div class="mp-prix" id="mPrix">0 FCFA</div></div>
      <button class="mp-fermer" onclick="fermerModal()">✕</button>
    </div>
    <div class="mp-corps">
      <div class="mp-desc" id="mDesc" style="display:none"></div>
      <?php foreach([
        ['Cuisson',       'optCuisson',  ['Bien cuit','À point','Saignant']],
        ['Découpe',       'optDecoupe',  ['Entier','Demi','Morceaux']],
        ['Accompagnement','optAccomp',   ['Alloko','Frites','Riz','Aucun']],
        ['Sauce',         'optSauce',    ['Pimentée','Tomate','Oignon','Sans sauce']],
      ] as [$titre,$id,$opts]): ?>
      <div class="sect-opt">
        <h4><?= $titre ?></h4>
        <div class="chips-opt" id="<?= $id ?>">
          <?php foreach($opts as $i=>$o): ?>
          <div class="chip-opt <?= $i===0?'sel':'' ?>" onclick="selOpt(this)"><?= $o ?></div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
      <div class="ctrl-qte-wrap">
        <span style="font-size:14px;font-weight:600;color:#fff">Quantité</span>
        <div class="ctrl-qte">
          <button class="btn-qte" onclick="chgQte(-1)">−</button>
          <span class="val-qte" id="valQte">1</span>
          <button class="btn-qte" onclick="chgQte(1)">+</button>
        </div>
      </div>
      <textarea class="form-control" id="notePerso" placeholder="Instructions spéciales (allergies, préférences...)" rows="2"></textarea>
    </div>
    <div class="mp-pied">
      <div class="apercu-tot">Total : <span id="totApercu">0 FCFA</span></div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-contour" onclick="fermerModal()">Annuler</button>
        <button class="btn btn-orange" onclick="confirmerAjout()">🛒 Ajouter</button>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer_client.php'; ?>
<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
<script>
let pc={id:null,prix:0,quantite:1};
function ouvrirPerso(id,nom,prix,icone,photo,desc){
  pc={id,nom,prix,quantite:1};
  document.getElementById('mNom').textContent=nom;
  document.getElementById('mPrix').textContent=prix.toLocaleString('fr')+' FCFA';
  const ph=document.getElementById('mPhoto');
  if(photo){ph.style.backgroundImage="url('"+photo+"')";ph.textContent='';}
  else{ph.style.backgroundImage='';ph.textContent=icone;}
  const de=document.getElementById('mDesc');
  if(desc){de.textContent=desc;de.style.display='block';}else de.style.display='none';
  document.getElementById('valQte').textContent=1;
  document.getElementById('notePerso').value='';
  document.querySelectorAll('.chips-opt').forEach(g=>g.querySelectorAll('.chip-opt').forEach((c,i)=>c.classList.toggle('sel',i===0)));
  majTot();
  document.getElementById('fondModal').classList.add('ouvert');
}
function fermerModal(){document.getElementById('fondModal').classList.remove('ouvert');}
function selOpt(el){el.closest('.chips-opt').querySelectorAll('.chip-opt').forEach(c=>c.classList.remove('sel'));el.classList.add('sel');}
function chgQte(d){pc.quantite=Math.max(1,pc.quantite+d);document.getElementById('valQte').textContent=pc.quantite;majTot();}
function majTot(){document.getElementById('totApercu').textContent=(pc.prix*pc.quantite).toLocaleString('fr')+' FCFA';}
function get(id){return document.querySelector('#'+id+' .chip-opt.sel')?.textContent??'';}
function confirmerAjout(){
  fetch(BASE_URL+'/api/panier',{method:'POST',headers:{'Content-Type':'application/json'},
    body:JSON.stringify({action:'ajouter',id_produit:pc.id,quantite:pc.quantite,
      cuisson:get('optCuisson'),decoupe:get('optDecoupe'),accompagnement:get('optAccomp'),sauce:get('optSauce'),
      note:document.getElementById('notePerso').value})
  }).then(r=>r.json()).then(d=>{
    fermerModal();
    document.querySelectorAll('.compteur-panier').forEach(el=>{el.textContent=d.total_quantite;el.style.display=d.total_quantite>0?'':'none';});
    notif('✅ '+pc.nom+' ajouté au panier !');
  }).catch(()=>{fermerModal();notif('✅ Ajouté !');});
}
function notif(msg){const n=document.createElement('div');n.style.cssText='position:fixed;bottom:24px;right:24px;background:#231608;color:#fff;padding:12px 20px;border-radius:10px;font-size:13px;z-index:999;border:1px solid rgba(232,133,10,.4)';n.textContent=msg;document.body.appendChild(n);setTimeout(()=>n.remove(),2500);}
function filtrerCat(el){
  document.querySelectorAll('.filtre-cat').forEach(b=>b.classList.remove('actif'));el.classList.add('actif');
  const cat=el.dataset.cat;
  document.querySelectorAll('.bloc-cat').forEach(b=>b.style.display=(!cat||b.dataset.cat===cat)?'':'none');
}
document.getElementById('rechMenu').addEventListener('input',function(){
  const q=this.value.toLowerCase();
  document.querySelectorAll('.carte-prod').forEach(c=>{c.style.display=(c.querySelector('.prod-nom')?.textContent.toLowerCase().includes(q))?'':'none';});
});
function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}
</script>
</body></html>
