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
    <div><h1 class="titre-page-admin">Gestion des produits</h1><nav class="fil-ariane">Admin › Produits · <?= count($produits) ?> au catalogue</nav></div>
    <button class="btn btn-orange btn-sm" onclick="ouvrirModal()">+ Nouveau produit</button>
  </div>

  <?php if ($message): ?><div class="alerte alerte-succes" style="margin-bottom:16px">✅ <?= htmlspecialchars($message) ?></div><?php endif; ?>

  <!-- Filtres rapides -->
  <div class="barre-filtres" style="margin-bottom:16px">
    <div class="groupe-filtre">
      <div class="libelle-filtre">Rechercher</div>
      <input type="text" id="rechercheTable" class="form-control" placeholder="Nom du produit..." oninput="filtrerTable()" style="width:220px">
    </div>
    <div class="groupe-filtre">
      <div class="libelle-filtre">Catégorie</div>
      <select id="filtreCat" class="form-control" onchange="filtrerTable()" style="width:180px">
        <option value="">Toutes</option>
        <?php $cats=array_unique(array_column($produits,'categorie')); foreach($cats as $c): ?>
        <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="groupe-filtre">
      <div class="libelle-filtre">Disponibilité</div>
      <select id="filtreDispo" class="form-control" onchange="filtrerTable()" style="width:150px">
        <option value="">Tous</option>
        <option value="1">Disponibles</option>
        <option value="0">Épuisés</option>
      </select>
    </div>
  </div>

  <div class="enveloppe-tableau">
    <table class="tableau-admin" id="tableProduits">
      <thead>
        <tr>
          <th>Produit</th>
          <th>Catégorie</th>
          <th>Prix</th>
          <th>Photo</th>
          <th>Disponible</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produits as $p): ?>
        <tr data-nom="<?= strtolower(htmlspecialchars($p['nom'])) ?>" data-cat="<?= htmlspecialchars($p['categorie']) ?>" data-dispo="<?= $p['disponible']?'1':'0' ?>">
          <td>
            <div class="prod-table-ligne">
              <div class="pt-icone"><?= htmlspecialchars($p['icone']??'🍗') ?></div>
              <div>
                <div class="pt-nom"><?= htmlspecialchars($p['nom']) ?></div>
                <div class="pt-cat" style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($p['description']??'') ?></div>
              </div>
            </div>
          </td>
          <td><span class="badge badge-gris"><?= htmlspecialchars($p['categorie']) ?></span></td>
          <td style="font-weight:700;color:var(--orange)"><?= number_format($p['prix'],0,',',' ') ?> FCFA</td>
          <td>
            <?php if (!empty($p['photo_url'])): ?>
            <img src="<?= htmlspecialchars($p['photo_url']) ?>" alt="" style="width:44px;height:44px;border-radius:8px;object-fit:cover;border:1px solid var(--bord)">
            <?php else: ?>
            <span style="font-size:11px;color:var(--texte-att)">Aucune</span>
            <?php endif; ?>
          </td>
          <td>
            <label class="toggle" title="<?= $p['disponible']?'Désactiver':'Activer' ?>">
              <input type="checkbox" <?= $p['disponible']?'checked':'' ?> onchange="basculerProduit(<?= (int)$p['id'] ?>,this.checked)">
              <span class="toggle-curseur"></span>
            </label>
          </td>
          <td>
            <div class="actions-cellule">
              <button class="btn-action" title="Modifier" onclick="ouvrirModif(<?= htmlspecialchars(json_encode($p)) ?>)">✏️</button>
              <form method="POST" action="<?= BASE_URL ?>/admin/produits" style="display:inline" onsubmit="return confirm('Supprimer ce produit ?')">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button class="btn-action danger" type="submit" title="Supprimer">🗑</button>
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

<!-- Modal Ajouter / Modifier -->
<div class="fond-modal" id="modalProduit">
  <div class="modal" style="width:560px">
    <div class="modal-entete">
      <h3 id="modalTitre">Nouveau produit</h3>
      <button class="modal-fermer" onclick="fermerModal()">✕</button>
    </div>
    <form method="POST" action="<?= BASE_URL ?>/admin/produits" id="formProduit">
      <input type="hidden" name="action" id="actionChamp" value="ajouter">
      <input type="hidden" name="id" id="idChamp" value="">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <div class="form-groupe" style="grid-column:1/-1">
          <label class="form-libelle">Nom du produit</label>
          <input type="text" name="nom" id="fNom" class="form-control" required placeholder="Poulet braisé entier">
        </div>
        <div class="form-groupe">
          <label class="form-libelle">Catégorie</label>
          <input type="text" name="categorie" id="fCat" class="form-control" required placeholder="Poulet" list="suggestCats">
          <datalist id="suggestCats">
            <?php foreach ($cats??[] as $c): ?><option value="<?= htmlspecialchars($c) ?>"><?php endforeach; ?>
            <option value="Poulet"><option value="Lapin"><option value="Caille"><option value="Viandes"><option value="Accompagnement"><option value="Boissons">
          </datalist>
        </div>
        <div class="form-groupe">
          <label class="form-libelle">Prix (FCFA)</label>
          <input type="number" name="prix" id="fPrix" class="form-control" required placeholder="4500" min="0">
        </div>
        <div class="form-groupe">
          <label class="form-libelle">Icône emoji</label>
          <input type="text" name="icone" id="fIcone" class="form-control" placeholder="🍗" maxlength="4">
        </div>
        <div class="form-groupe">
          <label class="form-libelle">URL Photo</label>
          <input type="url" name="photo_url" id="fPhoto" class="form-control" placeholder="https://...">
        </div>
        <div class="form-groupe" style="grid-column:1/-1">
          <label class="form-libelle">Description</label>
          <textarea name="description" id="fDesc" class="form-control" rows="3" placeholder="Poulet entier grillé à la braise, épices maison..."></textarea>
        </div>
      </div>
      <!-- Aperçu photo -->
      <div id="apercuPhoto" style="display:none;margin-top:10px">
        <img id="imgApercu" src="" alt="Aperçu" style="width:80px;height:80px;border-radius:10px;object-fit:cover;border:1px solid var(--bord)">
      </div>
      <div class="modal-pied">
        <button type="button" class="btn btn-contour" onclick="fermerModal()">Annuler</button>
        <button type="submit" class="btn btn-orange" id="btnSubmit">Ajouter le produit</button>
      </div>
    </form>
  </div>
</div>

<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script>
function ouvrirModal(){
  document.getElementById('modalTitre').textContent='Nouveau produit';
  document.getElementById('actionChamp').value='ajouter';
  document.getElementById('btnSubmit').textContent='Ajouter le produit';
  document.getElementById('formProduit').reset();
  document.getElementById('apercuPhoto').style.display='none';
  document.getElementById('modalProduit').classList.add('ouvert');
}
function ouvrirModif(p){
  document.getElementById('modalTitre').textContent='Modifier le produit';
  document.getElementById('actionChamp').value='modifier';
  document.getElementById('idChamp').value=p.id;
  document.getElementById('fNom').value=p.nom||'';
  document.getElementById('fCat').value=p.categorie||'';
  document.getElementById('fPrix').value=p.prix||'';
  document.getElementById('fIcone').value=p.icone||'';
  document.getElementById('fDesc').value=p.description||'';
  document.getElementById('fPhoto').value=p.photo_url||'';
  document.getElementById('btnSubmit').textContent='Enregistrer les modifications';
  if(p.photo_url){document.getElementById('imgApercu').src=p.photo_url;document.getElementById('apercuPhoto').style.display='block';}
  document.getElementById('modalProduit').classList.add('ouvert');
}
function fermerModal(){document.getElementById('modalProduit').classList.remove('ouvert');}

document.getElementById('fPhoto').addEventListener('input',function(){
  const v=this.value;
  if(v){document.getElementById('imgApercu').src=v;document.getElementById('apercuPhoto').style.display='block';}
  else document.getElementById('apercuPhoto').style.display='none';
});

function basculerProduit(id,dispo){
  fetch(BASE_URL+'/api/produit',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'basculer',id,disponible:dispo})})
  .catch(()=>{});
}

function filtrerTable(){
  const rech=document.getElementById('rechercheTable').value.toLowerCase();
  const cat=document.getElementById('filtreCat').value;
  const dispo=document.getElementById('filtreDispo').value;
  document.querySelectorAll('#tableProduits tbody tr').forEach(tr=>{
    const m=(!rech||tr.dataset.nom.includes(rech))&&(!cat||tr.dataset.cat===cat)&&(!dispo||tr.dataset.dispo===dispo);
    tr.style.display=m?'':'none';
  });
}
</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body></html>
