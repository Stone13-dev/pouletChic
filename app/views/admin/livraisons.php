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
    <div><h1 class="titre-page-admin">Gestion des livraisons</h1><nav class="fil-ariane">Admin › Livraisons</nav></div>
    <button class="btn btn-orange btn-sm" onclick="document.getElementById('modalZone').classList.add('ouvert')">+ Nouvelle zone</button>
  </div>

  <!-- Commandes en livraison -->
  <div class="carte-graphe" style="margin-bottom:16px">
    <div class="graphe-entete"><div><h3>Commandes en cours de livraison</h3><p><?= count($cmd_livraison) ?> commandes actives</p></div></div>
    <?php if (empty($cmd_livraison)): ?>
    <div style="text-align:center;padding:24px;color:var(--texte-sec)">Aucune livraison en cours</div>
    <?php else: ?>
    <div class="enveloppe-tableau"><table class="tableau-admin">
      <thead><tr><th>Référence</th><th>Client</th><th>Adresse</th><th>Livreur</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($cmd_livraison as $c): ?>
        <tr>
          <td style="font-weight:700;color:var(--orange)"><?= htmlspecialchars($c['reference']) ?></td>
          <td><?= htmlspecialchars($c['nom_client']??'-') ?></td>
          <td style="color:var(--texte-sec)"><?= htmlspecialchars($c['adresse_livraison']??'Non précisée') ?></td>
          <td>
            <form method="POST" action="<?= BASE_URL ?>/admin/commandes" style="display:flex;gap:6px">
              <input type="hidden" name="action" value="assigner_livreur">
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <select name="id_livreur" class="form-control form-control-sm" style="width:140px;padding:5px 8px;font-size:12px">
                <option value="">Assigner...</option>
                <?php foreach ($livreurs as $l): ?>
                <option value="<?= $l['id'] ?>" <?= $c['id_livreur']==$l['id']?'selected':'' ?>><?= htmlspecialchars($l['prenom'].' '.$l['nom']) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-orange btn-sm" type="submit">OK</button>
            </form>
          </td>
          <td>
            <form method="POST" action="<?= BASE_URL ?>/admin/commandes">
              <input type="hidden" name="action" value="changer_statut">
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <input type="hidden" name="statut" value="livre">
              <button class="btn btn-sm" style="background:var(--vert-bg);color:var(--vert);border:1px solid rgba(74,222,128,.25)">✓ Marquer livré</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </div>

  <!-- Zones de livraison -->
  <div class="carte-graphe">
    <div class="graphe-entete"><div><h3>Zones de livraison</h3><p>Frais et délais par zone</p></div></div>
    <div class="enveloppe-tableau"><table class="tableau-admin">
      <thead><tr><th>Zone</th><th>Frais</th><th>Délai estimé</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($zones)): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--texte-sec);padding:24px">Aucune zone définie</td></tr>
        <?php endif; ?>
        <?php foreach ($zones as $z): ?>
        <tr>
          <td style="font-weight:600;color:#fff">📍 <?= htmlspecialchars($z['nom']) ?></td>
          <td style="color:var(--orange);font-weight:700"><?= number_format($z['frais'],0,',',' ') ?> FCFA</td>
          <td style="color:var(--texte-sec)"><?= (int)$z['delai_min'] ?> min</td>
          <td><span class="badge <?= $z['actif']?'badge-vert':'badge-rouge' ?>"><?= $z['actif']?'Active':'Inactive' ?></span></td>
          <td>
            <div class="actions-cellule">
              <form method="POST" action="<?= BASE_URL ?>/admin/livraisons" style="display:inline">
                <input type="hidden" name="action" value="supprimer_zone">
                <input type="hidden" name="id" value="<?= (int)$z['id'] ?>">
                <button class="btn-action danger" type="submit" onclick="return confirm('Supprimer cette zone ?')">🗑</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>

  <!-- Livreurs -->
  <div class="carte-graphe" style="margin-top:16px">
    <div class="graphe-entete"><div><h3>Équipe de livreurs</h3><p><?= count($livreurs) ?> livreurs disponibles</p></div></div>
    <?php if (empty($livreurs)): ?>
    <div style="text-align:center;padding:24px;color:var(--texte-sec)">Aucun livreur enregistré. Ajoutez des utilisateurs avec le rôle "livreur".</div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;margin-top:12px">
      <?php foreach ($livreurs as $l): ?>
      <div style="background:rgba(255,255,255,.04);border:1px solid var(--bord);border-radius:var(--rayon);padding:16px;text-align:center">
        <div style="width:48px;height:48px;background:var(--orange-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:700;color:var(--orange);margin:0 auto 10px"><?= strtoupper(substr($l['prenom']??'L',0,1)) ?></div>
        <div style="font-size:13px;font-weight:600;color:#fff"><?= htmlspecialchars($l['prenom'].' '.$l['nom']) ?></div>
        <div style="font-size:12px;color:var(--texte-att);margin-top:4px"><?= htmlspecialchars($l['telephone']??'') ?></div>
        <span class="badge badge-vert" style="margin-top:8px">Disponible</span>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <?php include __DIR__ . '/../includes/footer_admin.php'; ?>
</div>

<!-- Modal nouvelle zone -->
<div class="fond-modal" id="modalZone">
  <div class="modal">
    <div class="modal-entete"><h3>Nouvelle zone de livraison</h3><button class="modal-fermer" onclick="document.getElementById('modalZone').classList.remove('ouvert')">✕</button></div>
    <form method="POST" action="<?= BASE_URL ?>/admin/livraisons">
      <input type="hidden" name="action" value="ajouter_zone">
      <div class="form-groupe"><label class="form-libelle">Nom de la zone</label><input type="text" name="nom" class="form-control" placeholder="Ex: Fidjrossè" required></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
        <div class="form-groupe"><label class="form-libelle">Frais (FCFA)</label><input type="number" name="frais" class="form-control" placeholder="1000" required></div>
        <div class="form-groupe"><label class="form-libelle">Délai (min)</label><input type="number" name="delai_min" class="form-control" placeholder="30" required></div>
      </div>
      <div class="modal-pied"><button type="button" class="btn btn-contour" onclick="document.getElementById('modalZone').classList.remove('ouvert')">Annuler</button><button type="submit" class="btn btn-orange">Créer la zone</button></div>
    </form>
  </div>
</div>
<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body></html>
