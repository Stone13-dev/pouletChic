<?php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre_page) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/admin.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body class="corps-admin">
<?php include __DIR__ . '/../includes/navbar_admin.php'; ?>
<div class="contenu-admin">

  <div class="rangee-titre-admin">
    <div>
      <h1 class="titre-page-admin">Tableau de bord</h1>
      <nav class="fil-ariane">Admin › Vue d'ensemble · <?= date('d/m/Y') ?></nav>
    </div>
    <a href="<?= BASE_URL ?>/admin/rapports" class="btn btn-orange btn-sm">📊 Rapports complets</a>
  </div>

  <!-- KPIs du jour -->
  <div class="grille-kpi4">
    <div class="kpi4" style="border-color:rgba(232,133,10,.3)">
      <div class="k4-libelle">CA Aujourd'hui</div>
      <div class="k4-valeur" style="color:var(--orange)"><?= number_format($kpis_jour['ca_jour']??0,0,',',' ') ?> <small>FCFA</small></div>
      <div class="k4-tendance" style="color:var(--texte-sec)"><?= $kpis_jour['nb_jour']??0 ?> commandes ce jour</div>
    </div>
    <div class="kpi4" style="border-color:rgba(74,222,128,.3)">
      <div class="k4-libelle">CA Total</div>
      <div class="k4-valeur" style="color:var(--vert)"><?= number_format($kpis['chiffre_affaires']??0,0,',',' ') ?> <small>FCFA</small></div>
      <div class="k4-tendance" style="color:var(--texte-sec)">Toutes périodes confondues</div>
    </div>
    <div class="kpi4" style="border-color:rgba(96,165,250,.3)">
      <div class="k4-libelle">Commandes totales</div>
      <div class="k4-valeur" style="color:var(--bleu)"><?= $kpis['nb_commandes']??0 ?></div>
      <div class="k4-tendance" style="color:var(--texte-sec)">Panier moyen : <?= number_format($kpis['panier_moyen']??0,0,',',' ') ?> FCFA</div>
    </div>
    <div class="kpi4" style="border-color:rgba(251,191,36,.3)">
      <div class="k4-libelle">Clients enregistrés</div>
      <div class="k4-valeur" style="color:var(--jaune)"><?= $kpis['nb_clients']??0 ?></div>
      <div class="k4-tendance" style="color:var(--texte-sec)"><?= count($produits) ?> produits au catalogue</div>
    </div>
  </div>

  <div class="grille-dashboard" style="margin-top:16px">
    <div class="dash-gauche">

      <!-- Graphe ventes 30j -->
      <div class="carte-graphe">
        <div class="graphe-entete">
          <div><h3>Ventes des 30 derniers jours</h3><p>Chiffre d'affaires journalier</p></div>
        </div>
        <canvas id="grapheVentes" height="110"></canvas>
      </div>

      <!-- Commandes récentes -->
      <div class="carte-graphe">
        <div class="graphe-entete">
          <div><h3>Commandes récentes</h3><p>Les 5 dernières commandes</p></div>
          <a href="<?= BASE_URL ?>/admin/commandes" class="btn btn-sm btn-contour">Voir tout →</a>
        </div>
        <?php if (empty($commandes_recentes)): ?>
        <div style="text-align:center;padding:24px;color:var(--texte-sec)">Aucune commande</div>
        <?php else: ?>
        <?php
        $couleurs=['en_attente'=>'badge-jaune','en_preparation'=>'badge-orange','pret'=>'badge-bleu','en_livraison'=>'badge-orange','livre'=>'badge-vert','annule'=>'badge-rouge'];
        $labels=['en_attente'=>'En attente','en_preparation'=>'En préparation','pret'=>'Prête','en_livraison'=>'En livraison','livre'=>'Livrée','annule'=>'Annulée'];
        foreach ($commandes_recentes as $c): ?>
        <div class="cmd-item">
          <div class="cmd-av"><?= $c['mode_recuperation']==='livraison'?'🚚':($c['mode_recuperation']==='emporter'?'📦':'🪑') ?></div>
          <div>
            <div class="cmd-id"><?= htmlspecialchars($c['reference']) ?></div>
            <div class="cmd-meta"><?= htmlspecialchars($c['nom_client']??'Client') ?> · <?= date('H:i', strtotime($c['date_commande'])) ?></div>
          </div>
          <div class="cmd-droite">
            <div class="cmd-prix"><?= number_format($c['montant_total'],0,',',' ') ?> FCFA</div>
            <div class="cmd-statut"><span class="badge <?= $couleurs[$c['statut']]??'badge-gris' ?>"><?= $labels[$c['statut']]??$c['statut'] ?></span></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>

    </div>
    <div class="dash-droite">

      <!-- Répartition paiements -->
      <div class="carte-graphe">
        <div class="graphe-entete"><div><h3>Modes de paiement</h3></div></div>
        <canvas id="graphePaiements" height="160"></canvas>
        <?php foreach ($repartition_paiements as $r): ?>
        <div style="display:flex;align-items:center;justify-content:space-between;padding:7px 0;border-top:1px solid var(--bord-clair);font-size:12px">
          <span style="color:var(--texte-sec)"><?= ucfirst(str_replace('_',' ',$r['methode_paiement'])) ?></span>
          <span style="font-weight:700;color:#fff"><?= $r['pourcentage'] ?>%</span>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Top produits -->
      <div class="carte-graphe">
        <div class="graphe-entete"><div><h3>Top produits</h3><p>Les plus commandés</p></div></div>
        <?php if (empty($plus_vendus)): ?>
        <div style="text-align:center;padding:16px;color:var(--texte-sec);font-size:12px">Pas encore de données</div>
        <?php else: ?>
        <?php foreach (array_slice($plus_vendus,0,5) as $i=>$p): ?>
        <div class="stock-item">
          <div class="si-icone"><?= htmlspecialchars($p['icone']??'🍗') ?></div>
          <div>
            <div class="si-nom"><?= htmlspecialchars($p['nom']) ?></div>
            <div class="si-stock" style="color:var(--texte-att)"><?= $p['total_vendu'] ?> vendus</div>
          </div>
          <div class="si-droite">
            <span class="badge badge-orange">#<?= $i+1 ?></span>
          </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/admin/rapports" class="btn btn-sm btn-contour" style="width:100%;justify-content:center;margin-top:10px">Voir les rapports →</a>
      </div>

      <!-- Alertes stock -->
      <div class="carte-graphe">
        <div class="graphe-entete"><div><h3>Produits désactivés</h3><p>Ruptures de stock</p></div></div>
        <?php $indispos = array_filter($produits, fn($p)=>!$p['disponible']); ?>
        <?php if (empty($indispos)): ?>
        <div style="text-align:center;padding:12px;color:var(--vert);font-size:12px">✅ Tous les produits sont disponibles</div>
        <?php else: ?>
        <?php foreach ($indispos as $p): ?>
        <div class="stock-item">
          <div class="si-icone"><?= htmlspecialchars($p['icone']??'🍗') ?></div>
          <div>
            <div class="si-nom"><?= htmlspecialchars($p['nom']) ?></div>
            <div class="si-stock">Épuisé / désactivé</div>
          </div>
          <form method="POST" action="<?= BASE_URL ?>/admin/produits">
            <input type="hidden" name="action" value="basculer">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <input type="hidden" name="disponible" value="1">
            <button class="btn-action succes" type="submit" title="Réactiver">✓</button>
          </form>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>

    </div>
  </div>

  <!-- Liens rapides -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:16px">
    <?php foreach ([
      ['href'=>'/admin/commandes','ico'=>'📦','label'=>'Commandes','sous'=>'Gérer les statuts'],
      ['href'=>'/admin/produits', 'ico'=>'🍗','label'=>'Produits',  'sous'=>'Ajouter / modifier'],
      ['href'=>'/admin/livraisons','ico'=>'🚚','label'=>'Livraisons','sous'=>'Zones & livreurs'],
      ['href'=>'/admin/promos',   'ico'=>'🎁','label'=>'Promos',    'sous'=>'Codes de réduction'],
    ] as $l): ?>
    <a href="<?= BASE_URL.$l['href'] ?>" style="background:#1e1408;border:1px solid var(--bord);border-radius:var(--rayon-lg);padding:16px;display:flex;gap:12px;align-items:center;transition:.15s;text-decoration:none" onmouseover="this.style.borderColor='rgba(232,133,10,.4)'" onmouseout="this.style.borderColor='rgba(255,255,255,.1)'">
      <div style="font-size:24px"><?= $l['ico'] ?></div>
      <div><div style="font-size:13px;font-weight:700;color:#fff"><?= $l['label'] ?></div><div style="font-size:11px;color:var(--texte-att)"><?= $l['sous'] ?></div></div>
    </a>
    <?php endforeach; ?>
  </div>

  <?php include __DIR__ . '/../includes/footer_admin.php'; ?>
</div>

<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script>
// Graphe ventes
const dv = <?= json_encode(array_map(fn($d)=>['j'=>substr($d['jour'],5),'ca'=>(int)$d['ca']], $stats_jours)) ?>;
if (dv.length) {
  new Chart(document.getElementById('grapheVentes'), {
    type:'line',
    data:{labels:dv.map(d=>d.j),datasets:[{data:dv.map(d=>d.ca),borderColor:'#E8850A',borderWidth:2,pointBackgroundColor:'#E8850A',fill:true,backgroundColor:'rgba(232,133,10,.08)',tension:.4}]},
    options:{plugins:{legend:{display:false},tooltip:{callbacks:{label:c=>c.raw.toLocaleString('fr')+' FCFA'}}},scales:{y:{ticks:{callback:v=>v>=1000?(v/1000)+'K':v},grid:{color:'rgba(255,255,255,.05)'},border:{color:'rgba(255,255,255,.1)'}},x:{grid:{display:false},border:{color:'rgba(255,255,255,.1)'}}}}
  });
}

// Graphe paiements (donut)
const dp = <?= json_encode(array_values($repartition_paiements)) ?>;
if (dp.length) {
  new Chart(document.getElementById('graphePaiements'), {
    type:'doughnut',
    data:{labels:dp.map(d=>d.methode_paiement),datasets:[{data:dp.map(d=>d.nombre),backgroundColor:['#E8850A','#16a34a','#2563eb','#d97706'],borderWidth:0}]},
    options:{plugins:{legend:{display:false}},cutout:'70%'}
  });
}
</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body></html>
