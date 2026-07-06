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
    <div><h1 class="titre-page-admin">Codes Promo</h1><nav class="fil-ariane">Admin › Codes Promo</nav></div>
    <button class="btn btn-orange btn-sm" onclick="document.getElementById('modalPromo').classList.add('ouvert')">+ Nouveau code</button>
  </div>

  <div class="enveloppe-tableau">
    <table class="tableau-admin">
      <thead><tr><th>Code</th><th>Réduction</th><th>Type</th><th>Expiration</th><th>Utilisations</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($promos)): ?>
        <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--texte-sec)">Aucun code promo créé</td></tr>
        <?php endif; ?>
        <?php foreach ($promos as $p): ?>
        <tr>
          <td style="font-weight:800;color:var(--orange);font-family:monospace;font-size:15px;letter-spacing:1px"><?= htmlspecialchars($p['code']) ?></td>
          <td style="font-weight:700;color:#fff"><?= $p['reduction'] ?><?= $p['type_reduction']==='pourcentage'?'%':' FCFA' ?></td>
          <td><span class="badge <?= $p['type_reduction']==='pourcentage'?'badge-bleu':'badge-orange' ?>"><?= $p['type_reduction']==='pourcentage'?'Pourcentage':'Montant fixe' ?></span></td>
          <td style="color:var(--texte-sec)"><?= $p['date_expiration'] ? date('d/m/Y', strtotime($p['date_expiration'])) : 'Sans limite' ?></td>
          <td style="color:var(--texte-sec)"><?= (int)($p['utilisations_actuelles']??0) ?><?= $p['utilisations_max'] ? ' / '.$p['utilisations_max'] : '' ?></td>
          <td>
            <form method="POST" action="<?= BASE_URL ?>/admin/promos" style="display:inline">
              <input type="hidden" name="action" value="basculer">
              <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
              <input type="hidden" name="actif" value="<?= $p['actif']?'0':'1' ?>">
              <button type="submit" class="badge <?= $p['actif']?'badge-vert':'badge-rouge' ?>" style="cursor:pointer;border:none"><?= $p['actif']?'Actif':'Inactif' ?></button>
            </form>
          </td>
          <td>
            <form method="POST" action="<?= BASE_URL ?>/admin/promos" style="display:inline">
              <input type="hidden" name="action" value="supprimer">
              <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
              <button class="btn-action danger" type="submit" onclick="return confirm('Supprimer ce code ?')">🗑</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php include __DIR__ . '/../includes/footer_admin.php'; ?>
</div>

<div class="fond-modal" id="modalPromo">
  <div class="modal">
    <div class="modal-entete"><h3>Nouveau code promo</h3><button class="modal-fermer" onclick="document.getElementById('modalPromo').classList.remove('ouvert')">✕</button></div>
    <form method="POST" action="<?= BASE_URL ?>/admin/promos">
      <input type="hidden" name="action" value="creer">
      <div class="form-groupe"><label class="form-libelle">Code</label><input type="text" name="code" class="form-control" placeholder="EX: BIENVENUE20" required style="text-transform:uppercase"></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
        <div class="form-groupe"><label class="form-libelle">Réduction</label><input type="number" name="reduction" class="form-control" placeholder="20" required></div>
        <div class="form-groupe">
          <label class="form-libelle">Type</label>
          <select name="type" class="form-control">
            <option value="pourcentage">Pourcentage (%)</option>
            <option value="montant">Montant fixe (FCFA)</option>
          </select>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
        <div class="form-groupe"><label class="form-libelle">Date d'expiration</label><input type="date" name="expiration" class="form-control"></div>
        <div class="form-groupe"><label class="form-libelle">Utilisations max</label><input type="number" name="max" class="form-control" placeholder="Illimité"></div>
      </div>
      <div class="modal-pied">
        <button type="button" class="btn btn-contour" onclick="document.getElementById('modalPromo').classList.remove('ouvert')">Annuler</button>
        <button type="submit" class="btn btn-orange">Créer le code</button>
      </div>
    </form>
  </div>
</div>
<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body></html>
