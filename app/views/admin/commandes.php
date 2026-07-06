<?php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/admin.css">
</head>
<body class="corps-admin">
<?php include __DIR__ . '/../includes/navbar_admin.php'; ?>
<div class="contenu-admin">
  <div class="rangee-titre-admin">
    <div><h1 class="titre-page-admin">Gestion des commandes</h1><nav class="fil-ariane">Admin › Commandes · <?= count($commandes) ?> résultat(s)</nav></div>
  </div>

  <!-- Filtres -->
  <div class="barre-filtres">
    <form method="GET" action="<?= BASE_URL ?>/admin/commandes" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;width:100%">
      <div class="groupe-filtre">
        <div class="libelle-filtre">Référence</div>
        <input type="text" name="reference" class="form-control" placeholder="CMD-XXXX" value="<?= htmlspecialchars($filtre_reference??'') ?>" style="width:160px">
      </div>
      <div class="groupe-filtre">
        <div class="libelle-filtre">Statut</div>
        <select name="statut" class="form-control" style="width:180px">
          <option value="">Tous</option>
          <?php foreach(['en_attente'=>'En attente','en_preparation'=>'En préparation','pret'=>'Prête','en_livraison'=>'En livraison','livre'=>'Livrée','annule'=>'Annulée'] as $v=>$l): ?>
          <option value="<?= $v ?>" <?= ($filtre_statut??'')===$v?'selected':'' ?>><?= $l ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" class="btn btn-orange btn-sm">Filtrer</button>
        <a href="<?= BASE_URL ?>/admin/commandes" class="btn btn-contour btn-sm">Réinitialiser</a>
      </div>
    </form>
  </div>

  <!-- Onglets rapides statuts -->
  <div class="onglets" style="margin-bottom:12px">
    <a href="<?= BASE_URL ?>/admin/commandes" class="onglet <?= empty($filtre_statut)?'actif':'' ?>">Toutes</a>
    <?php foreach(['en_attente'=>'⏳ Attente','en_preparation'=>'🔥 Préparation','en_livraison'=>'🚚 Livraison','livre'=>'✅ Livrées'] as $v=>$l): ?>
    <a href="<?= BASE_URL ?>/admin/commandes?statut=<?= $v ?>" class="onglet <?= ($filtre_statut??'')===$v?'actif':'' ?>"><?= $l ?></a>
    <?php endforeach; ?>
  </div>

  <div class="enveloppe-tableau">
    <table class="tableau-admin">
      <thead>
        <tr><th>Référence</th><th>Client</th><th>Mode</th><th>Total</th><th>Paiement</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php
        $couleurs=['en_attente'=>'badge-jaune','en_preparation'=>'badge-orange','pret'=>'badge-bleu','en_livraison'=>'badge-orange','livre'=>'badge-vert','annule'=>'badge-rouge'];
        $labels=['en_attente'=>'En attente','en_preparation'=>'En préparation','pret'=>'Prête','en_livraison'=>'En livraison','livre'=>'Livrée','annule'=>'Annulée'];
        if (empty($commandes)): ?>
        <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--texte-sec)">Aucune commande trouvée</td></tr>
        <?php endif;
        foreach ($commandes as $c): ?>
        <tr>
          <td style="font-weight:800;color:var(--orange)"><?= htmlspecialchars($c['reference']) ?></td>
          <td>
            <div style="font-size:13px;font-weight:600;color:#fff"><?= htmlspecialchars($c['nom_client']??'Client') ?></div>
            <div style="font-size:11px;color:var(--texte-att)"><?= htmlspecialchars($c['tel_client']??'') ?></div>
          </td>
          <td><?= $c['mode_recuperation']==='livraison'?'🚚 Livraison':($c['mode_recuperation']==='emporter'?'📦 À emporter':'🪑 Sur place') ?></td>
          <td style="font-weight:700;color:var(--orange)"><?= number_format($c['montant_total'],0,',',' ') ?> FCFA</td>
          <td><span class="badge badge-gris"><?= htmlspecialchars(str_replace('_',' ',ucfirst($c['methode_paiement']??''))) ?></span></td>
          <td>
            <select class="form-control" style="width:150px;padding:5px 8px;font-size:12px" onchange="changerStatut(<?= (int)$c['id'] ?>,this.value)">
              <?php foreach($labels as $v=>$l): ?>
              <option value="<?= $v ?>" <?= $c['statut']===$v?'selected':'' ?>><?= $l ?></option>
              <?php endforeach; ?>
            </select>
          </td>
          <td style="color:var(--texte-sec);font-size:12px"><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
          <td>
            <div class="actions-cellule">
              <button class="btn-action" title="Voir détails" onclick="voirDetails(<?= (int)$c['id'] ?>)">👁</button>
              <?php if (!empty($c['adresse_livraison'])): ?>
              <a href="https://www.google.com/maps/search/<?= urlencode($c['adresse_livraison']) ?>" target="_blank" class="btn-action" title="Voir sur Maps">📍</a>
              <?php endif; ?>
              <?php if (!empty($c['tel_client'])): ?>
              <a href="https://wa.me/<?= preg_replace('/\D/','',$c['tel_client']) ?>" target="_blank" class="btn-action" title="WhatsApp"><svg viewBox="0 0 24 24" width="16" height="16" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></a>
              <?php endif; ?>
              <form method="POST" action="<?= BASE_URL ?>/admin/commandes" style="display:inline" onsubmit="return confirm('Supprimer cette commande ?')">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button class="btn-action danger" type="submit">🗑</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php include __DIR__ . '/../includes/footer_admin.php'; ?>
</div>

<!-- Modal détails commande -->
<div class="fond-modal" id="modalDetails">
  <div class="modal" style="width:560px;max-height:90vh;overflow-y:auto">
    <div class="modal-entete">
      <h3>Détail commande</h3>
      <button class="modal-fermer" onclick="document.getElementById('modalDetails').classList.remove('ouvert')">✕</button>
    </div>
    <div id="contenuDetails" style="padding:8px 0"></div>
  </div>
</div>

<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script>
function changerStatut(id, statut){
  fetch(BASE_URL+'/api/statut',{
    method:'POST',headers:{'Content-Type':'application/json'},
    body:JSON.stringify({id,statut})
  }).then(r=>r.json()).then(d=>{
    if(d.succes) afficherNotif('✅ Statut mis à jour');
  });
}

function voirDetails(id){
  // Appel simple pour afficher les infos depuis le tableau
  const row = document.querySelector(`[onclick="voirDetails(${id})"]`).closest('tr');
  const cells = row.querySelectorAll('td');
  const ref = cells[0].textContent.trim();
  const client = cells[1].querySelector('div').textContent.trim();
  const tel = cells[1].querySelectorAll('div')[1]?.textContent.trim() || '';
  const mode = cells[2].textContent.trim();
  const total = cells[3].textContent.trim();
  const paiement = cells[4].textContent.trim();

  document.getElementById('contenuDetails').innerHTML = `
    <div style="padding:0 4px">
      <div style="background:rgba(232,133,10,.08);border-radius:8px;padding:14px;margin-bottom:14px">
        <div style="font-size:18px;font-weight:800;color:var(--orange);margin-bottom:4px">${ref}</div>
        <div style="font-size:12px;color:var(--texte-sec)">Commande en cours de traitement</div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px">
        <div style="background:rgba(255,255,255,.04);border-radius:8px;padding:12px"><div style="font-size:11px;color:var(--texte-att);margin-bottom:4px">CLIENT</div><div style="font-size:13px;font-weight:600;color:#fff">${client}</div>${tel?`<div style="font-size:12px;color:var(--orange)">${tel}</div>`:''}</div>
        <div style="background:rgba(255,255,255,.04);border-radius:8px;padding:12px"><div style="font-size:11px;color:var(--texte-att);margin-bottom:4px">MODE</div><div style="font-size:13px;font-weight:600;color:#fff">${mode}</div></div>
        <div style="background:rgba(255,255,255,.04);border-radius:8px;padding:12px"><div style="font-size:11px;color:var(--texte-att);margin-bottom:4px">TOTAL</div><div style="font-size:16px;font-weight:800;color:var(--orange)">${total}</div></div>
        <div style="background:rgba(255,255,255,.04);border-radius:8px;padding:12px"><div style="font-size:11px;color:var(--texte-att);margin-bottom:4px">PAIEMENT</div><div style="font-size:13px;font-weight:600;color:#fff">${paiement}</div></div>
      </div>
      ${tel?`<div style="display:flex;gap:8px;margin-top:8px">
        <a href="https://wa.me/${tel.replace(/\D/g,'')}" target="_blank" style="flex:1;background:#25D366;color:#fff;padding:10px;border-radius:8px;text-align:center;font-weight:700;font-size:13px"><svg viewBox="0 0 24 24" width="16" height="16" fill="#fff" style="vertical-align:middle;margin-right:4px"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg> WhatsApp</a>
        <a href="tel:${tel}" style="flex:1;background:var(--orange);color:#fff;padding:10px;border-radius:8px;text-align:center;font-weight:700;font-size:13px">📞 Appeler</a>
      </div>`:''}
    </div>`;
  document.getElementById('modalDetails').classList.add('ouvert');
}

function afficherNotif(msg){
  const n=document.createElement('div');
  n.style.cssText='position:fixed;bottom:24px;right:24px;background:#231608;color:#fff;padding:12px 20px;border-radius:10px;font-size:13px;z-index:999;border:1px solid rgba(232,133,10,.4)';
  n.textContent=msg; document.body.appendChild(n); setTimeout(()=>n.remove(),2500);
}
</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body></html>
