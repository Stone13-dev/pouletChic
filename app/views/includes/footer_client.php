<?php // app/views/includes/footer_client.php ?>
<section class="section-comment">
  <div class="conteneur">
    <h2 style="font-size:20px;font-weight:800;color:#fff;margin-bottom:6px;">Comment ça marche ?</h2>
    <p class="sous-titre-comment">Commandez votre grillade en 3 étapes simples</p>
    <div class="grille-etapes">
      <div class="carte-etape">
        <div class="num-etape">1</div>
        <h4>Choisissez votre grillade</h4>
        <p>Parcourez le menu, sélectionnez vos produits et personnalisez cuisson, découpe et accompagnement.</p>
      </div>
      <div class="carte-etape">
        <div class="num-etape">2</div>
        <h4>Payez en un clic</h4>
        <p>Espèces à la livraison, MTN MoMo ou Moov Money — choisissez ce qui vous convient.</p>
      </div>
      <div class="carte-etape">
        <div class="num-etape">3</div>
        <h4>Recevez chaud chez vous</h4>
        <p>Suivez votre commande en temps réel. Un livreur vous apporte votre grillade encore chaude.</p>
      </div>
    </div>
  </div>
</section>

<footer class="pied-site">
  <div class="conteneur">
    <div class="pied-haut">
      <div class="pied-marque">
        <div class="logo-pied-rang">
          <div class="logo-boite">🍗</div>
          <span class="logo-nom">Poulet Chic</span>
        </div>
        <p>Grillades fraîches livrées à Cotonou et environs.<br>Commandez en ligne, payez Mobile Money.</p>
      </div>
      <div class="pied-col">
        <h4>Navigation</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/accueil">Accueil</a></li>
          <li><a href="<?= BASE_URL ?>/grillades">Menu complet</a></li>
          <li><a href="<?= BASE_URL ?>/commande">Mon panier</a></li>
          <li><a href="<?= BASE_URL ?>/contact">Contact</a></li>
        </ul>
      </div>
      <div class="pied-col">
        <h4>Contact</h4>
        <ul>
          <li><a href="tel:+22997000000">+229 97 00 00 00</a></li>
          <li><a href="mailto:contact@pouletchic.com">contact@pouletchic.com</a></li>
          <li>Cotonou, Bénin</li>
          <li>Lun – Dim &middot; 17h – 23h</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="barre-pied-bas">
    <div class="conteneur barre-pied-interieur">
      <span>v1.0.0 &middot; Poulet Chic &copy; <?= date('Y') ?></span>
      <div class="statut-pied">
        <span class="point-vert"></span>
        Système opérationnel
      </div>
    </div>
  </div>
</footer>
