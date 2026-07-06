<?php $page_active = 'commande'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <style>
    .disposition-commande{display:grid;grid-template-columns:1fr 320px;gap:24px;padding:36px 0 52px;align-items:start}
    .titre-section{font-size:17px;font-weight:700;color:#fff;margin-bottom:16px}
    .vide-panier{text-align:center;padding:60px 0}
    .vide-panier .big-ico{font-size:64px;display:block;margin-bottom:16px}
    /* Articles */
    .article-panier{background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:14px 16px;margin-bottom:10px;display:flex;align-items:center;gap:14px;transition:.2s}
    .article-panier:hover{border-color:var(--orange-bord)}
    .ap-icone{width:48px;height:48px;background:var(--orange-light);border-radius:var(--rayon-sm);display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0}
    .ap-nom{font-size:14px;font-weight:600;color:#fff}
    .ap-meta{font-size:12px;color:var(--texte-att);margin-top:2px}
    .ap-prix-unit{font-size:13px;color:var(--texte-sec);min-width:90px;text-align:right}
    .ap-total{font-size:15px;font-weight:700;color:var(--orange);min-width:90px;text-align:right}
    .ctrl-qte{display:flex;align-items:center;gap:8px}
    .btn-qte{width:28px;height:28px;border:1px solid var(--bord);background:rgba(255,255,255,.06);border-radius:50%;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--texte-pri)}
    .btn-qte:hover{border-color:var(--orange);color:var(--orange)}
    .val-qte{font-size:14px;font-weight:600;min-width:18px;text-align:center;color:#fff}
    /* Modes */
    .groupe-mode{display:flex;gap:10px;margin-bottom:14px}
    .radio-mode{flex:1}.radio-mode input[type=radio]{display:none}
    .radio-mode label{display:flex;align-items:center;gap:10px;border:1px solid var(--bord);border-radius:var(--rayon);padding:12px 14px;cursor:pointer;background:#1e1408;transition:.15s;font-size:13px;color:var(--texte-sec)}
    .radio-mode input:checked+label{border-color:var(--orange);background:var(--orange-light);color:var(--orange);font-weight:600}
    /* Zones */
    .zone-select{width:100%;padding:9px 12px;background:rgba(255,255,255,.06);border:1px solid var(--bord);border-radius:var(--rayon-sm);color:#fff;font-size:13px;outline:none;margin-top:8px}
    .zone-select:focus{border-color:var(--orange)}
    /* Adresses sauvegardées */
    .adresses-chips{display:flex;gap:6px;flex-wrap:wrap;margin-top:6px}
    .chip-adresse{border:1px solid var(--bord);border-radius:20px;padding:5px 12px;font-size:11px;cursor:pointer;background:rgba(255,255,255,.04);color:var(--texte-sec);transition:.15s}
    .chip-adresse:hover{border-color:var(--orange);color:var(--orange)}
    /* Paiement */
    .groupe-paiement{display:flex;gap:10px;flex-wrap:wrap}
    .radio-paiement{flex:1;min-width:120px}.radio-paiement input[type=radio]{display:none}
    .radio-paiement label{display:flex;flex-direction:column;align-items:center;gap:4px;border:1px solid var(--bord);border-radius:var(--rayon);padding:12px;cursor:pointer;background:#1e1408;transition:.15s;font-size:13px;color:var(--texte-sec);text-align:center}
    .radio-paiement input:checked+label{border-color:var(--orange);background:var(--orange-light);color:var(--orange)}
    /* Promo */
    .champ-promo{display:flex;gap:8px;margin-top:10px}
    .input-promo{flex:1;padding:9px 12px;background:rgba(255,255,255,.06);border:1px solid var(--bord);border-radius:var(--rayon-sm);color:#fff;font-size:13px;outline:none;text-transform:uppercase}
    .input-promo:focus{border-color:var(--orange)}
    .btn-promo{background:var(--orange);color:#fff;border:none;padding:9px 16px;border-radius:var(--rayon-sm);font-weight:700;font-size:13px;cursor:pointer}
    .promo-ok{font-size:12px;color:var(--vert);margin-top:5px}
    .promo-err{font-size:12px;color:var(--rouge);margin-top:5px}
    /* Résumé */
    .carte-resume{background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);overflow:hidden;position:sticky;top:72px}
    .cr-entete{background:var(--orange);padding:14px 18px}
    .cr-entete h3{font-size:15px;font-weight:700;color:#fff}
    .cr-corps{padding:16px 18px}
    .article-resume{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--bord-clair)}
    .article-resume:last-of-type{border-bottom:none}
    .ar-ico{width:30px;height:30px;background:var(--orange-light);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
    .ar-nom{font-size:12px;font-weight:600;color:#fff;flex:1}
    .ar-prix{font-size:13px;font-weight:700;color:var(--orange);white-space:nowrap}
    .section-total{padding:14px 18px;border-top:1px solid var(--bord);background:rgba(0,0,0,.2)}
    .rangee-total{display:flex;justify-content:space-between;font-size:13px;color:var(--texte-sec);margin-bottom:6px}
    .rangee-total.promo-ligne{color:var(--vert)}
    .total-final{display:flex;justify-content:space-between;font-size:16px;font-weight:800;color:var(--orange);margin-top:10px}
    .btn-confirmer{width:100%;background:var(--orange);color:#fff;border:none;padding:13px;border-radius:var(--rayon-sm);font-size:15px;font-weight:700;cursor:pointer;margin-top:14px;transition:.15s}
    .btn-confirmer:hover{background:var(--orange-hover)}
    .champs-livraison{margin-top:12px;display:none}
    .champs-livraison.visible{display:block}
    @media(max-width:768px){.disposition-commande{grid-template-columns:1fr}.groupe-mode{flex-direction:column}}
  </style>
</head>
<body>
<?php include __DIR__ . '/../includes/navbar_client.php'; ?>
<div class="hero-page">
  <h1>Finaliser votre commande</h1>
  <p>Vos grillades vous attendent !</p>
  <div class="diviseur"></div>
</div>

<div class="conteneur">
  <div class="disposition-commande">
    <!-- GAUCHE -->
    <div>
      <div class="titre-section">🛒 Mon panier</div>
      <div id="articlesPanier">
        <?php if (empty($panier)): ?>
        <div class="vide-panier">
          <span class="big-ico">🛒</span>
          <div style="font-size:18px;font-weight:700;color:#fff;margin-bottom:8px">Panier vide</div>
          <p style="color:var(--texte-sec);margin-bottom:20px">Ajoutez des grillades depuis notre menu.</p>
          <a href="<?= BASE_URL ?>/grillades" class="btn btn-orange btn-lg">🍗 Voir le menu</a>
        </div>
        <?php else: ?>
        <?php foreach ($panier as $idx => $article): ?>
        <div class="article-panier" data-idx="<?= $idx ?>" data-prix="<?= (int)$article['prix'] ?>">
          <div class="ap-icone"><?= htmlspecialchars($article['icone']??'🍗') ?></div>
          <div style="flex:1">
            <div class="ap-nom"><?= htmlspecialchars($article['nom']) ?></div>
            <div class="ap-meta"><?= htmlspecialchars(implode(' · ', array_filter([$article['cuisson']??'',$article['decoupe']??'',$article['accompagnement']??'']))) ?></div>
          </div>
          <div class="ap-prix-unit"><?= number_format($article['prix'],0,',',' ') ?> FCFA</div>
          <div class="ctrl-qte">
            <button class="btn-qte" onclick="modifierArticle(this,-1)">−</button>
            <span class="val-qte"><?= (int)$article['quantite'] ?></span>
            <button class="btn-qte" onclick="modifierArticle(this,1)">+</button>
          </div>
          <div class="ap-total"><?= number_format($article['prix']*$article['quantite'],0,',',' ') ?> FCFA</div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <?php if (!empty($panier)): ?>
      <!-- Mode de récupération -->
      <div style="margin-top:28px">
        <div class="titre-section" style="font-size:16px">📍 Mode de récupération</div>
        <div class="groupe-mode">
          <div class="radio-mode"><input type="radio" name="mode" id="modeLiv" value="livraison" checked onchange="mettreAJourMode()"><label for="modeLiv">🚚<span><strong>Livraison</strong><small style="display:block;font-size:11px;margin-top:2px">À domicile</small></span></label></div>
          <div class="radio-mode"><input type="radio" name="mode" id="modeEmp" value="emporter" onchange="mettreAJourMode()"><label for="modeEmp">📦<span><strong>À emporter</strong><small style="display:block;font-size:11px;margin-top:2px">Prêt en 20 min</small></span></label></div>
          <div class="radio-mode"><input type="radio" name="mode" id="modeSur" value="sur_place" onchange="mettreAJourMode()"><label for="modeSur">🪑<span><strong>Sur place</strong><small style="display:block;font-size:11px;margin-top:2px">Table disponible</small></span></label></div>
        </div>

        <div class="champs-livraison visible" id="champsLiv">
          <!-- Zone de livraison -->
          <div class="form-groupe">
            <label class="form-libelle">Zone de livraison</label>
            <select class="zone-select form-control" id="zoneSelect" onchange="mettreAJourFrais()">
              <?php foreach ($zones as $z): ?>
              <option value="<?= (int)$z['frais'] ?>" data-delai="<?= (int)$z['delai_min'] ?>"><?= htmlspecialchars($z['nom']) ?> — <?= number_format($z['frais'],0,',',' ') ?> FCFA · ~<?= $z['delai_min'] ?> min</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-groupe" style="margin-top:12px">
            <label class="form-libelle">Adresse de livraison</label>
            <input type="text" id="adresse" class="form-control" placeholder="Quartier, rue, repère...">
            <?php if (!empty($adresses_sauvegardees)): ?>
            <div style="font-size:11px;color:var(--texte-att);margin-top:6px">Adresses sauvegardées :</div>
            <div class="adresses-chips">
              <?php foreach ($adresses_sauvegardees as $adr): ?>
              <div class="chip-adresse" onclick="document.getElementById('adresse').value='<?= htmlspecialchars($adr, ENT_QUOTES) ?>'"><?= htmlspecialchars($adr) ?></div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
          <div class="form-groupe" style="margin-top:12px">
            <label class="form-libelle">Téléphone</label>
            <input type="tel" id="telephone" class="form-control" placeholder="+229 97 XX XX XX">
          </div>
          <div class="form-groupe" style="margin-top:12px">
            <label class="form-libelle">Note de livraison (optionnel)</label>
            <input type="text" id="noteLiv" class="form-control" placeholder="Ex: Portail bleu, 2e maison à gauche...">
          </div>
          <!-- Google Maps -->
          <a href="https://www.google.com/maps/search/Poulet+Chic+Cotonou" target="_blank" style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:var(--orange);margin-top:8px">📍 Voir notre localisation sur Google Maps →</a>
        </div>

        <div class="champs-livraison" id="champsTable">
          <div class="form-groupe">
            <label class="form-libelle">Numéro de table</label>
            <input type="number" id="numTable" class="form-control" placeholder="Ex: 5" style="max-width:200px">
          </div>
        </div>
      </div>

      <!-- Paiement -->
      <div style="margin-top:28px">
        <div class="titre-section" style="font-size:16px">💳 Paiement</div>
        <div class="groupe-paiement">
          <div class="radio-paiement"><input type="radio" name="paiement" id="payKkia" value="kkiapay" checked><label for="payKkia"><span style="font-size:20px">📱</span><strong>Mobile Money</strong><small style="font-size:10px;opacity:.7">MTN / Moov / Free</small></label></div>
          <div class="radio-paiement"><input type="radio" name="paiement" id="payEsp" value="especes"><label for="payEsp"><span style="font-size:20px">💵</span><strong>Espèces</strong><small style="font-size:10px;opacity:.7">À la livraison</small></label></div>
        </div>
      </div>
      <!-- KkiaPay overlay (caché, affiché après création commande) -->
      <div id="kkiapayOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:1000;align-items:center;justify-content:center">
        <div style="background:#1e1408;border:1px solid rgba(255,255,255,.15);border-radius:var(--rayon-lg);padding:40px;max-width:400px;width:90%;text-align:center">
          <div style="font-size:48px;margin-bottom:12px">📱</div>
          <h3 style="color:#fff;font-size:18px;margin-bottom:6px">Paiement Mobile Money</h3>
          <p style="color:var(--texte-sec);font-size:13px;margin-bottom:20px">Cliquez sur le bouton ci-dessous pour payer via MTN MoMo, Moov Money ou Free Money.</p>
          <div id="kkiapayContainer"></div>
          <p style="color:var(--texte-att);font-size:11px;margin-top:16px">Vous serez redirigé après le paiement.</p>
          <button onclick="document.getElementById('kkiapayOverlay').style.display='none'" style="margin-top:12px;background:none;border:1px solid rgba(255,255,255,.2);color:var(--texte-sec);padding:8px 20px;border-radius:var(--rayon-sm);cursor:pointer;font-size:13px">Annuler</button>
        </div>
      </div>

      <!-- Code promo -->
      <div style="margin-top:24px">
        <div class="titre-section" style="font-size:16px">🎁 Code promo</div>
        <div class="champ-promo">
          <input type="text" id="codePromo" class="input-promo" placeholder="BIENVENUE20">
          <button class="btn-promo" onclick="appliquerPromo()">Appliquer</button>
        </div>
        <div id="promoMsg"></div>
      </div>
      <?php endif; ?>
    </div>

    <!-- DROITE – Résumé -->
    <div class="carte-resume">
      <div class="cr-entete"><h3>Résumé de commande</h3></div>
      <div class="cr-corps">
        <?php foreach ($panier as $article): ?>
        <div class="article-resume">
          <div class="ar-ico"><?= htmlspecialchars($article['icone']??'🍗') ?></div>
          <div class="ar-nom"><?= $article['quantite'] ?>× <?= htmlspecialchars($article['nom']) ?></div>
          <div class="ar-prix"><?= number_format($article['prix']*$article['quantite'],0,',',' ') ?> FCFA</div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="section-total">
        <div class="rangee-total"><span>Sous-total</span><span id="resSousTotal">0 FCFA</span></div>
        <div class="rangee-total"><span>Livraison</span><span id="resFrais">0 FCFA</span></div>
        <div class="rangee-total promo-ligne" id="lignePromo" style="display:none"><span>🎁 Promo</span><span id="resPromo">-0 FCFA</span></div>
        <div class="total-final"><span>Total</span><span id="resTotal">0 FCFA</span></div>
        <?php if (!empty($panier)): ?>
        <button class="btn-confirmer" onclick="confirmerCommande()">✅ CONFIRMER ET PAYER</button>
        <?php else: ?>
        <a href="<?= BASE_URL ?>/grillades" class="btn-confirmer" style="display:block;text-align:center;text-decoration:none">🍗 Voir le menu</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer_client.php'; ?>
<script src="https://cdn.kkiapay.me/k.js"></script>
<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script>
let promoReduction=0, promoType='', fraisActuels=0;

function calculerTotaux(){
  let st=0;
  document.querySelectorAll('.article-panier').forEach(a=>{
    const prix=parseInt(a.dataset.prix), qte=parseInt(a.querySelector('.val-qte').textContent);
    if(!isNaN(prix)&&!isNaN(qte)){a.querySelector('.ap-total').textContent=(prix*qte).toLocaleString('fr')+' FCFA'; st+=prix*qte;}
  });
  fraisActuels=document.querySelector('input[name=mode]:checked')?.value==='livraison'?
    parseInt(document.getElementById('zoneSelect')?.value||0):0;
  let reduc=promoType==='pourcentage'?Math.round((st+fraisActuels)*promoReduction/100):(promoType==='montant'?promoReduction:0);
  const total=Math.max(0,st+fraisActuels-reduc);
  document.getElementById('resSousTotal').textContent=st.toLocaleString('fr')+' FCFA';
  document.getElementById('resFrais').textContent=fraisActuels.toLocaleString('fr')+' FCFA';
  document.getElementById('resTotal').textContent=total.toLocaleString('fr')+' FCFA';
  const lp=document.getElementById('lignePromo');
  if(reduc>0){lp.style.display='flex';document.getElementById('resPromo').textContent='-'+reduc.toLocaleString('fr')+' FCFA';}
  else lp.style.display='none';
}

function modifierArticle(btn,d){
  const a=btn.closest('.article-panier'),vq=a.querySelector('.val-qte');
  let q=Math.max(0,parseInt(vq.textContent)+d);
  vq.textContent=q;
  if(q===0){a.style.opacity='.35';a.style.pointerEvents='none';}
  calculerTotaux();
}

function mettreAJourMode(){
  const m=document.querySelector('input[name=mode]:checked')?.value;
  document.getElementById('champsLiv').classList.toggle('visible',m==='livraison');
  document.getElementById('champsTable').classList.toggle('visible',m==='surplace');
  calculerTotaux();
}

function mettreAJourFrais(){ calculerTotaux(); }

function appliquerPromo(){
  const code=document.getElementById('codePromo').value.trim();
  if(!code) return;
  fetch(BASE_URL+'/api/promo',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({code})})
  .then(r=>r.json()).then(d=>{
    const m=document.getElementById('promoMsg');
    if(d.valide){promoReduction=d.reduction;promoType=d.type;m.innerHTML='<div class="promo-ok">✅ '+d.message+'</div>';calculerTotaux();}
    else{promoReduction=0;promoType='';m.innerHTML='<div class="promo-err">❌ '+d.message+'</div>';}
  });
}

function confirmerCommande(){
  const mode=document.querySelector('input[name=mode]:checked')?.value;
  const pay=document.querySelector('input[name=paiement]:checked')?.value;
  if(mode==='livraison'&&!document.getElementById('adresse').value.trim()){
    alert('Veuillez saisir votre adresse.'); return;
  }
  document.querySelector('.btn-confirmer').textContent='⏳ En cours...';
  document.querySelector('.btn-confirmer').disabled=true;
  fetch(BASE_URL+'/api/commande',{
    method:'POST',headers:{'Content-Type':'application/json'},
    body:JSON.stringify({
      action:'confirmer', mode, paiement:pay,
      frais_livraison:fraisActuels,
      code_promo:document.getElementById('codePromo').value||'',
      adresse:document.getElementById('adresse')?.value||'',
      telephone:document.getElementById('telephone')?.value||'',
      note:document.getElementById('noteLiv')?.value||'',
      numero_table:document.getElementById('numTable')?.value||''
    })
  }).then(r=>r.json()).then(d=>{
    if(d.succes){
      if(pay==='kkiapay'&&d.montant_total){
        ouvrirKkiaPay(d.montant_total,d.id_commande);
      } else {
        window.location.href=BASE_URL+'/confirmation?cmd='+encodeURIComponent(d.id_commande)+'&pay='+encodeURIComponent(pay||'');
      }
    } else {
      alert('Erreur : '+(d.erreur||'Réessayez.'));document.querySelector('.btn-confirmer').disabled=false;document.querySelector('.btn-confirmer').textContent='✅ CONFIRMER ET PAYER';
    }
  }).catch(()=>{alert('Erreur réseau. Réessayez.');document.querySelector('.btn-confirmer').disabled=false;document.querySelector('.btn-confirmer').textContent='✅ CONFIRMER ET PAYER';});
}

function ouvrirKkiaPay(montant,ref){
  const container=document.getElementById('kkiapayContainer');
  container.innerHTML='<kkiapay-widget amount="'+montant+'" key="b03e7ab06f1f11f1bd594f967bfe0a38" callback="'+BASE_URL+'/api/paiement/kkiapay/callback?ref='+encodeURIComponent(ref)+'"></kkiapay-widget>';
  document.getElementById('kkiapayOverlay').style.display='flex';
}
function basculerMenuMobile(){document.getElementById('menuMobile').classList.toggle('ouvert');}
calculerTotaux();
</script>
</body></html>
