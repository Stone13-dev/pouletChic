/* ============================================================
   POULET CHIC — JavaScript global
   BASE_URL est injecté dans chaque vue par PHP
   ============================================================ */

'use strict';

// Sécurité : BASE_URL défini en fallback si non injecté
if (typeof BASE_URL === 'undefined') {
  window.BASE_URL = '';
}

// ── Notification toast ──────────────────────────────────────────────────────
function afficherNotif(message, type = 'succes') {
  const couleurs = {
    succes       : { bg: '#1a1a1a', texte: '#fff' },
    erreur       : { bg: '#dc2626', texte: '#fff' },
    avertissement: { bg: '#d97706', texte: '#fff' },
  };
  const c = couleurs[type] || couleurs.succes;

  const el = document.createElement('div');
  el.style.cssText = [
    'position:fixed', 'bottom:24px', 'right:24px',
    `background:${c.bg}`, `color:${c.texte}`,
    'padding:12px 20px', 'border-radius:10px',
    'font-size:13px', 'z-index:9999',
    'box-shadow:0 4px 16px rgba(0,0,0,.2)',
    'transition:opacity .3s', 'opacity:1',
  ].join(';');
  el.textContent = message;
  document.body.appendChild(el);

  setTimeout(() => {
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 300);
  }, 2500);
}

// ── Menu mobile (client) ────────────────────────────────────────────────────
function basculerMenuMobile() {
  const menu = document.getElementById('menuMobile');
  if (!menu) return;
  const estOuvert = menu.classList.toggle('ouvert');
  menu.setAttribute('aria-hidden', String(!estOuvert));
}

// ── Menu utilisateur (admin) ────────────────────────────────────────────────
function basculerMenuUtilisateur() {
  document.getElementById('menuUtilisateur')?.classList.toggle('ouvert');
}

document.addEventListener('click', function (e) {
  if (!e.target.closest('.admin-utilisateur') && !e.target.closest('.menu-utilisateur')) {
    document.getElementById('menuUtilisateur')?.classList.remove('ouvert');
  }
});

// ── Ajout au panier via fetch ───────────────────────────────────────────────
function ajouterAuPanier(idProduit, options = {}) {
  return fetch(BASE_URL + '/api/panier', {
    method:  'POST',
    headers: { 'Content-Type': 'application/json' },
    body:    JSON.stringify({ action: 'ajouter', id_produit: idProduit, quantite: 1, ...options }),
  })
    .then(r => {
      if (!r.ok) throw new Error('Réponse serveur invalide.');
      return r.json();
    })
    .then(d => {
      afficherNotif('✅ Produit ajouté au panier !');
      document.querySelectorAll('.compteur-panier').forEach(el => {
        el.textContent = d.total_quantite ?? '';
        el.style.display = (d.total_quantite > 0) ? 'inline' : 'none';
      });
      return d;
    })
    .catch(err => {
      console.error('[PouletChic][Panier]', err);
      afficherNotif('❌ Impossible d\'ajouter au panier.', 'erreur');
    });
}

// ── Toggle disponibilité produit (admin) ────────────────────────────────────
function basculerProduit(id, actif) {
  fetch(BASE_URL + '/api/produit', {
    method:  'POST',
    headers: { 'Content-Type': 'application/json' },
    body:    JSON.stringify({ action: 'basculer', id, disponible: actif ? 1 : 0 }),
  })
    .then(r => r.json())
    .then(d => {
      if (!d.succes) afficherNotif('❌ Échec de la mise à jour.', 'erreur');
    })
    .catch(() => afficherNotif('❌ Erreur réseau.', 'erreur'));
}

// ── Confirmation suppression générique ─────────────────────────────────────
function confirmerSuppression(nom) {
  return confirm('Supprimer "' + nom + '" ? Cette action est irréversible.');
}

// ── Sélection mode de récupération ─────────────────────────────────────────
function selectionnerMode(el, mode) {
  document.querySelectorAll('.carte-mode').forEach(c => c.classList.remove('sel'));
  el.classList.add('sel');
  sessionStorage.setItem('mode_recuperation', mode);

  const champsLivraison = document.getElementById('champsLivraison');
  const champsTable     = document.getElementById('champsTable');
  if (champsLivraison) champsLivraison.classList.toggle('visible', mode === 'livraison');
  if (champsTable)     champsTable.classList.toggle('visible',     mode === 'surplace');
}

// ── Calcul totaux panier (page commande) ────────────────────────────────────
function calculerTotaux() {
  let sousTotalBrut = 0;

  document.querySelectorAll('.article-panier').forEach(a => {
    const prix = parseInt(a.dataset.prix, 10) || 0;
    const qte  = parseInt(a.querySelector('.val-qte')?.textContent, 10) || 0;
    const tot  = prix * qte;
    const elTotal = a.querySelector('.ap-total');
    if (elTotal) elTotal.textContent = tot.toLocaleString('fr') + ' FCFA';
    sousTotalBrut += tot;
  });

  const mode  = document.querySelector('input[name=mode]:checked')?.value;
  const frais = (mode === 'livraison') ? 1000 : 0;
  const total = sousTotalBrut + frais;

  const maj = (id, val) => {
    const el = document.getElementById(id);
    if (el) el.textContent = val.toLocaleString('fr') + ' FCFA';
  };
  maj('sousTotal',       sousTotalBrut);
  maj('fraisLivraison',  frais);
  maj('totalFinal',      total);
  maj('resumeSousTotal', sousTotalBrut);
  maj('resumeLivraison', frais);
  maj('resumeTotal',     total);
}
