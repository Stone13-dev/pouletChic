# Poulet Chic — Guide de déploiement

## Structure du projet

```
Pouletchic/
├── app/
│   ├── controllers/
│   │   ├── ControleurClient.php   ← Pages client
│   │   └── ControleurAdmin.php    ← Pages admin (voir + supprimer)
│   ├── models/
│   │   ├── ModeleBase.php
│   │   ├── ModeleProduit.php
│   │   ├── ModeleCommande.php
│   │   └── ModeleUtilisateur.php
│   └── views/
│       ├── client/                ← accueil, grillades, commande, contact
│       ├── admin/                 ← tableau_de_bord, produits, commandes, utilisateurs
│       └── includes/              ← navbar, footer, erreur_404
├── config/
│   └── base_de_donnees.php        ← Connexion PDO singleton
├── core/
│   └── Routeur.php                ← Routeur MVC
├── public/                        ← Racine web Apache/Nginx
│   ├── index.php                  ← Point d'entrée unique
│   ├── .htaccess
│   ├── css/style.css + admin.css
│   └── js/app.js
└── poulet_chic_db.sql             ← Schéma + données de démo
```

## Prérequis

- PHP >= 8.1
- MySQL >= 5.7 / MariaDB >= 10.4
- Apache avec `mod_rewrite` activé

## Installation

### 1. Base de données
```sql
mysql -u root -p < poulet_chic_db.sql
```

### 2. Configuration BDD
Modifier `config/base_de_donnees.php` :
```php
private string $hote         = 'localhost';
private string $nom_bdd      = 'poulet_chic_db';
private string $utilisateur  = 'votre_user';
private string $mot_de_passe = 'votre_mot_de_passe';
```

### 3. Apache — DocumentRoot
Pointer le `DocumentRoot` vers le dossier `public/` :
```apache
<VirtualHost *:80>
    ServerName pouletchic.local
    DocumentRoot /var/www/html/Pouletchic/public
    <Directory /var/www/html/Pouletchic/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 4. Comptes de démonstration
| Rôle       | Email                      | Mot de passe |
|------------|----------------------------|--------------|
| Admin      | admin@pouletchic.com       | Admin@2024   |
| Gérant     | gerant@pouletchic.com      | Admin@2024   |
| Livreur    | livreur@pouletchic.com     | Admin@2024   |
| Client     | alice@example.com          | Admin@2024   |

> ⚠️ **Changer tous les mots de passe avant mise en production.**

## URLs principales

| Page                  | URL                          |
|-----------------------|------------------------------|
| Accueil client        | `/accueil`                   |
| Catalogue grillades   | `/grillades`                 |
| Panier / Commande     | `/commande`                  |
| Contact               | `/contact`                   |
| Dashboard admin       | `/admin/dashboard`           |
| Gestion produits      | `/admin/produits`            |
| Gestion commandes     | `/admin/commandes`           |
| Gestion utilisateurs  | `/admin/utilisateurs`        |

## Sécurité

- Toutes les requêtes BDD utilisent **PDO avec requêtes préparées** (zéro concaténation SQL).
- Les mots de passe sont hashés via `password_hash()` / `password_verify()` (bcrypt).
- Les entrées utilisateur sont filtrées avec `filter_input()` et `htmlspecialchars()`.
- Les cookies de session sont `httponly` + `samesite=Lax`.
- L'admin ne peut que **voir** et **supprimer** — aucune icône de modification.
