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
    <div><h1 class="titre-page-admin">Rapports & Analyses</h1><nav class="fil-ariane">Admin › Rapports</nav></div>
    <button class="btn btn-orange btn-sm" onclick="window.print()">⬇ Exporter PDF</button>
  </div>

  <!-- KPIs globaux -->
  <div class="grille-kpi4" style="margin-bottom:20px">
    <?php
    $kpi_liste = [
      ['label'=>'CA Total','valeur'=>number_format($kpis['chiffre_affaires']??0,0,',',' '),'unite'=>'FCFA','couleur'=>'var(--orange)'],
      ['label'=>'Commandes','valeur'=>$kpis['nb_commandes']??0,'unite'=>'','couleur'=>'#16a34a'],
      ['label'=>'Panier moyen','valeur'=>number_format($kpis['panier_moyen']??0,0,',',' '),'unite'=>'FCFA','couleur'=>'#2563eb'],
      ['label'=>'Clients','valeur'=>$kpis['nb_clients']??0,'unite'=>'','couleur'=>'var(--orange)'],
    ];
    foreach ($kpi_liste as $k): ?>
    <div class="kpi4">
      <div class="k4-libelle"><?= $k['label'] ?></div>
      <div class="k4-valeur" style="color:<?= $k['couleur'] ?>"><?= $k['valeur'] ?> <small><?= $k['unite'] ?></small></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px">
    <!-- Graphe CA 30 jours -->
    <div class="carte-graphe">
      <div class="graphe-entete">
        <div><h3>Ventes sur 30 jours</h3><p>CA journalier (FCFA)</p></div>
        <div class="groupe-btn-temps">
          <button class="btn-temps actif" onclick="afficherPeriode('mois')">30j</button>
          <button class="btn-temps" onclick="afficherPeriode('semaine')">7j</button>
        </div>
      </div>
      <canvas id="grapheVentes" height="120"></canvas>
    </div>
    <!-- Heures de forte activité -->
    <div class="carte-graphe">
      <div class="graphe-entete"><div><h3>Heures de pointe</h3><p>Top 5 heures les plus actives</p></div></div>
      <?php if (empty($heures_fortes)): ?>
      <div style="text-align:center;padding:24px;color:var(--texte-sec)">Données insuffisantes</div>
      <?php else: ?>
      <?php foreach ($heures_fortes as $h): ?>
      <div style="margin-bottom:10px">
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
          <span style="color:var(--texte-sec)"><?= sprintf('%02d', $h['heure']) ?>h00 – <?= sprintf('%02d', $h['heure']+1) ?>h00</span>
          <span style="font-weight:700;color:var(--orange)"><?= $h['nb'] ?> cmd</span>
        </div>
        <div style="background:rgba(255,255,255,.08);border-radius:3px;height:6px">
          <div style="background:var(--orange);border-radius:3px;height:6px;width:<?= min(100, $h['nb'] * 10) ?>%"></div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- Produits les plus vendus -->
  <div class="carte-graphe" style="margin-bottom:16px">
    <div class="graphe-entete"><div><h3>Produits les plus vendus</h3><p>Classement par quantité vendue</p></div></div>
    <?php if (empty($plus_vendus)): ?>
    <div style="text-align:center;padding:24px;color:var(--texte-sec)">Pas encore de ventes enregistrées</div>
    <?php else: ?>
    <div class="enveloppe-tableau"><table class="tableau-admin">
      <thead><tr><th>Rang</th><th>Produit</th><th>Catégorie</th><th>Qté vendue</th><th>Part</th></tr></thead>
      <tbody>
        <?php
        $max = $plus_vendus[0]['total_vendu'] ?? 1;
        foreach ($plus_vendus as $i => $p): ?>
        <tr>
          <td style="font-weight:800;color:var(--orange);font-size:16px">#<?= $i+1 ?></td>
          <td><div style="display:flex;align-items:center;gap:10px"><span style="font-size:20px"><?= htmlspecialchars($p['icone']??'🍗') ?></span><span style="font-weight:600;color:#fff"><?= htmlspecialchars($p['nom']) ?></span></div></td>
          <td><span class="badge badge-gris"><?= htmlspecialchars($p['categorie']) ?></span></td>
          <td style="font-weight:700;color:var(--vert)"><?= number_format($p['total_vendu']) ?></td>
          <td style="min-width:120px">
            <div style="background:rgba(255,255,255,.08);border-radius:3px;height:8px;width:100%">
              <div style="background:var(--orange);border-radius:3px;height:8px;width:<?= round($p['total_vendu']/$max*100) ?>%"></div>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </div>

  <?php include __DIR__ . '/../includes/footer_admin.php'; ?>
</div>

<script>const BASE_URL="<?= BASE_URL ?>";</script>
<script>
const donneesMois   = <?= json_encode(array_map(fn($d)=>['jour'=>$d['jour'],'ca'=>(int)$d['ca'],'nb'=>(int)$d['nb']], $stats_jours)) ?>;
const donneesSemaine= <?= json_encode(array_map(fn($d)=>['jour'=>$d['jour'],'ca'=>(int)$d['ca'],'nb'=>(int)$d['nb']], $stats_semaine)) ?>;

let grapheVentes = null;

function construireGraphe(donnees) {
  const labels = donnees.map(d => d.jour);
  const valeurs = donnees.map(d => d.ca);
  if (grapheVentes) grapheVentes.destroy();
  grapheVentes = new Chart(document.getElementById('grapheVentes'), {
    type: 'line',
    data: {
      labels,
      datasets: [{
        data: valeurs, borderColor: '#E8850A', borderWidth: 2,
        pointBackgroundColor: '#E8850A', fill: true,
        backgroundColor: 'rgba(232,133,10,.08)', tension: .4
      }]
    },
    options: {
      plugins: { legend:{display:false},
        tooltip:{callbacks:{label:ctx=>ctx.raw.toLocaleString('fr')+' FCFA'}}},
      scales: {
        y:{ticks:{callback:v=>v>=1000000?(v/1000000).toFixed(1)+'M':(v/1000)+'K'},grid:{color:'rgba(255,255,255,.05)'},border:{color:'rgba(255,255,255,.1)'}},
        x:{grid:{display:false},border:{color:'rgba(255,255,255,.1)'}}
      }
    }
  });
}

function afficherPeriode(p) {
  document.querySelectorAll('.btn-temps').forEach(b=>b.classList.remove('actif'));
  event.target.classList.add('actif');
  construireGraphe(p==='semaine' ? donneesSemaine : donneesMois);
}

// Init
if (donneesMois.length) construireGraphe(donneesMois);
else {
  // Données de démo
  const demo = Array.from({length:30},(_,i)=>({jour:`Jour ${i+1}`,ca:Math.floor(Math.random()*500000+200000),nb:Math.floor(Math.random()*20+5)}));
  construireGraphe(demo);
}
</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body></html>
