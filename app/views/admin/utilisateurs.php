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
    <div><h1 class="titre-page-admin"><?= ($filtre_role??'')==='livreur' ? 'Gestion des livreurs' : 'Gestion des utilisateurs' ?></h1><nav class="fil-ariane">Admin › <?= ($filtre_role??'')==='livreur' ? 'Livreurs' : 'Utilisateurs' ?> · <?= count($utilisateurs) ?> résultat(s)</nav></div>
    <?php if (($filtre_role??'')==='livreur'): ?>
    <button class="btn btn-orange btn-sm" onclick="ouvrirModalLivreur()">+ Ajouter un livreur</button>
    <?php endif; ?>
  </div>

  <?php if ($message): $type_msg = str_contains($message, '❌') ? 'alerte-erreur' : 'alerte-succes'; ?><div class="alerte <?= $type_msg ?>" style="margin-bottom:16px"><?= htmlspecialchars($message) ?></div><?php endif; ?>

  <!-- Filtres -->
  <div class="barre-filtres" style="margin-bottom:16px">
    <form method="GET" action="<?= BASE_URL ?>/admin/utilisateurs" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
      <div class="groupe-filtre">
        <div class="libelle-filtre">Rôle</div>
        <select name="role" class="form-control" style="width:140px">
          <option value="">Tous</option>
          <?php foreach(['client','livreur','gerant','admin'] as $r): ?>
          <option value="<?= $r ?>" <?= ($filtre_role??'')===$r?'selected':'' ?>><?= ucfirst($r) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="groupe-filtre">
        <div class="libelle-filtre">Statut</div>
        <select name="statut" class="form-control" style="width:140px">
          <option value="">Tous</option>
          <option value="actif" <?= ($filtre_statut??'')==='actif'?'selected':'' ?>>Actif</option>
          <option value="inactif" <?= ($filtre_statut??'')==='inactif'?'selected':'' ?>>Inactif</option>
        </select>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" class="btn btn-orange btn-sm">Filtrer</button>
        <a href="<?= BASE_URL ?>/admin/utilisateurs" class="btn btn-contour btn-sm">Réinitialiser</a>
      </div>
    </form>
  </div>

  <div style="display:grid;grid-template-columns:1fr 320px;gap:16px;align-items:start">
    <!-- Tableau utilisateurs -->
    <div class="enveloppe-tableau">
      <table class="tableau-admin">
        <thead>
          <tr><th>Utilisateur</th><th>Rôle</th><th>Téléphone</th><th>Points</th><th>Statut</th><th>Dernière connexion</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php
          $badge_role=['admin'=>'badge-rouge','gerant'=>'badge-orange','livreur'=>'badge-bleu','client'=>'badge-gris'];
          if (empty($utilisateurs)): ?>
          <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--texte-sec)">Aucun utilisateur</td></tr>
          <?php endif;
          foreach ($utilisateurs as $u): ?>
          <tr>
            <td>
              <div class="user-ligne">
                <div class="user-av"><?= strtoupper(substr($u['prenom']??'U',0,1)) ?></div>
                <div>
                  <div class="user-nom"><?= htmlspecialchars(($u['prenom']??'').' '.($u['nom']??'')) ?></div>
                  <div class="user-email"><?= htmlspecialchars($u['email']??'') ?></div>
                </div>
              </div>
            </td>
            <td><span class="badge <?= $badge_role[$u['role']]??'badge-gris' ?>"><?= ucfirst($u['role']) ?></span></td>
            <td style="color:var(--texte-sec)"><?= htmlspecialchars($u['telephone']??'—') ?></td>
            <td><span style="color:var(--orange);font-weight:700"><?= number_format($u['points_fidelite']??0) ?> pts</span></td>
            <td><span class="badge <?= ($u['statut_compte']??'')==='actif'?'badge-vert':'badge-rouge' ?>"><?= ucfirst($u['statut_compte']??'') ?></span></td>
            <td style="color:var(--texte-sec);font-size:12px"><?= !empty($u['derniere_connexion']) ? date('d/m/Y H:i', strtotime($u['derniere_connexion'])) : 'Jamais' ?></td>
            <td>
              <div class="actions-cellule">
                <?php if (($filtre_role??'')==='livreur'): ?>
                <button class="btn-action" title="Modifier" onclick="ouvrirModifLivreur(<?= htmlspecialchars(json_encode($u)) ?>)">✏️</button>
                <?php endif; ?>
                <?php if (!empty($u['telephone'])): ?>
                <a href="https://wa.me/<?= preg_replace('/\D/','',$u['telephone']) ?>" target="_blank" class="btn-action" title="WhatsApp"><svg viewBox="0 0 24 24" width="16" height="16" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></a>
                <a href="tel:<?= htmlspecialchars($u['telephone']) ?>" class="btn-action" title="Appeler">📞</a>
                <?php endif; ?>
                <form method="POST" action="<?= BASE_URL ?>/admin/utilisateurs" style="display:inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                  <input type="hidden" name="action" value="supprimer">
                  <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                  <button class="btn-action danger" type="submit">🗑</button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Clients fidèles sidebar -->
    <div class="carte-graphe">
      <div class="graphe-entete"><div><h3>Top clients fidèles</h3><p>Par nombre de commandes</p></div></div>
      <?php if (empty($clients_fideles)): ?>
      <div style="text-align:center;padding:16px;color:var(--texte-sec);font-size:12px">Aucune donnée</div>
      <?php else: ?>
      <?php foreach ($clients_fideles as $i=>$c): ?>
      <div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--bord-clair)">
        <div style="font-size:18px;min-width:28px;text-align:center"><?= $i===0?'🥇':($i===1?'🥈':($i===2?'🥉':'')) ?></div>
        <div style="width:30px;height:30px;background:var(--orange-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:var(--orange);flex-shrink:0"><?= strtoupper(substr($c['prenom']??'C',0,1)) ?></div>
        <div style="flex:1;min-width:0">
          <div style="font-size:12px;font-weight:600;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(($c['prenom']??'').' '.($c['nom']??'')) ?></div>
          <div style="font-size:11px;color:var(--texte-att)"><?= (int)$c['nb_commandes'] ?> cmd · <?= number_format($c['total_depense'],0,',',' ') ?> FCFA</div>
        </div>
        <span style="font-size:12px;font-weight:700;color:var(--orange)"><?= number_format($c['points_fidelite']??0) ?> pts</span>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
      <a href="<?= BASE_URL ?>/admin/fidelite" class="btn btn-sm btn-orange" style="width:100%;justify-content:center;margin-top:12px">🏆 Programme fidélité →</a>
    </div>
  </div>

  <?php include __DIR__ . '/../includes/footer_admin.php'; ?>
</div>

<!-- Modal Ajouter un livreur -->
<div class="fond-modal" id="modalLivreur">
  <div class="modal" style="width:480px">
    <div class="modal-entete">
      <h3>Ajouter un livreur</h3>
      <button class="modal-fermer" onclick="fermerModalLivreur()">✕</button>
    </div>
    <form method="POST" action="<?= BASE_URL ?>/admin/utilisateurs">
      <input type="hidden" name="action" value="ajouter_livreur">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <div class="form-groupe">
          <label class="form-libelle">Nom</label>
          <input type="text" name="nom" class="form-control" required placeholder="Koffi">
        </div>
        <div class="form-groupe">
          <label class="form-libelle">Prénom</label>
          <input type="text" name="prenom" class="form-control" required placeholder="Jean">
        </div>
        <div class="form-groupe" style="grid-column:1/-1">
          <label class="form-libelle">Email</label>
          <input type="email" name="email" class="form-control" required placeholder="livreur@pouletchic.com">
        </div>
        <div class="form-groupe">
          <label class="form-libelle">Téléphone</label>
          <input type="text" name="telephone" class="form-control" required placeholder="01 XX XX XX XX">
        </div>
        <div class="form-groupe">
          <label class="form-libelle">Mot de passe</label>
          <input type="password" name="mot_de_passe" class="form-control" required minlength="6">
        </div>
      </div>
      <div class="modal-pied">
        <button type="button" class="btn btn-contour" onclick="fermerModalLivreur()">Annuler</button>
        <button type="submit" class="btn btn-orange">Ajouter le livreur</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Modifier un livreur -->
<div class="fond-modal" id="modalModifLivreur">
  <div class="modal" style="width:480px">
    <div class="modal-entete">
      <h3>Modifier le livreur</h3>
      <button class="modal-fermer" onclick="fermerModifLivreur()">✕</button>
    </div>
    <form method="POST" action="<?= BASE_URL ?>/admin/utilisateurs">
      <input type="hidden" name="action" value="modifier_livreur">
      <input type="hidden" name="id" id="modifId" value="">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <div class="form-groupe">
          <label class="form-libelle">Nom</label>
          <input type="text" name="nom" id="modifNom" class="form-control" required>
        </div>
        <div class="form-groupe">
          <label class="form-libelle">Prénom</label>
          <input type="text" name="prenom" id="modifPrenom" class="form-control" required>
        </div>
        <div class="form-groupe" style="grid-column:1/-1">
          <label class="form-libelle">Email</label>
          <input type="email" name="email" id="modifEmail" class="form-control" required>
        </div>
        <div class="form-groupe">
          <label class="form-libelle">Téléphone</label>
          <input type="text" name="telephone" id="modifTel" class="form-control" required placeholder="01 XX XX XX XX">
        </div>
        <div class="form-groupe">
          <label class="form-libelle">Mot de passe <span style="color:var(--texte-att);font-weight:400">(laisser vide pour conserver)</span></label>
          <input type="password" name="mot_de_passe" id="modifMdp" class="form-control" minlength="6">
        </div>
      </div>
      <div class="modal-pied">
        <button type="button" class="btn btn-contour" onclick="fermerModifLivreur()">Annuler</button>
        <button type="submit" class="btn btn-orange">Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
<script>
function ouvrirModalLivreur(){document.getElementById('modalLivreur').classList.add('ouvert');}
function fermerModalLivreur(){document.getElementById('modalLivreur').classList.remove('ouvert');}
function ouvrirModifLivreur(u){
  document.getElementById('modifId').value=u.id;
  document.getElementById('modifNom').value=u.nom||'';
  document.getElementById('modifPrenom').value=u.prenom||'';
  document.getElementById('modifEmail').value=u.email||'';
  document.getElementById('modifTel').value=u.telephone||'';
  document.getElementById('modifMdp').value='';
  document.getElementById('modalModifLivreur').classList.add('ouvert');
}
function fermerModifLivreur(){document.getElementById('modalModifLivreur').classList.remove('ouvert');}
</script>
</body></html>
