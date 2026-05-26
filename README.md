# Touche pas au klaxon

Application de covoiturage inter-sites développée en PHP avec une architecture MVC.

## Description

Cette application permet aux employés d'une entreprise multi-sites de partager leurs trajets afin de favoriser le covoiturage. Elle est déployée sur l'intranet de l'entreprise.

**Fonctionnalités :**
- Page d'accueil publique : liste des trajets disponibles (places > 0, date future)
- Connexion / déconnexion
- Utilisateur connecté : voir les détails d'un trajet (modal), proposer/modifier/supprimer ses propres trajets
- Administrateur : gestion complète des utilisateurs, agences et trajets

## Stack technique

| Composant | Technologie |
|---|---|
| Langage | PHP 8.1+ |
| Architecture | MVC (sans framework) |
| Base de données | MySQL / MariaDB |
| Routeur | [izniburak/router](https://packagist.org/packages/izniburak/router) |
| CSS | Bootstrap 5.3 + Sass |
| Tests | PHPUnit 10 |
| Analyse statique | PHPStan niveau 6 |

## Prérequis

- PHP ≥ 8.1 avec extension PDO + PDO_MySQL
- MySQL ou MariaDB
- Composer
- Apache avec `mod_rewrite` (ou PHP built-in server)
- Node.js + npm (optionnel, pour compiler le SCSS)

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/VOTRE_USERNAME/covoiturage.git
cd covoiturage
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Configurer la base de données

Créez la base de données et importez les scripts SQL :

```bash
mysql -u root -p < database/create.sql
mysql -u root -p < database/seed.sql
```

### 4. Configurer la connexion

Éditez `config/database.php` :

```php
return [
    'host'     => 'localhost',
    'dbname'   => 'covoiturage',
    'charset'  => 'utf8mb4',
    'username' => 'root',     // votre utilisateur MySQL
    'password' => '',          // votre mot de passe MySQL
];
```

### 5. Configurer le serveur web

#### Option A — Apache (XAMPP / WAMP)

Pointez le `DocumentRoot` de votre VirtualHost vers le dossier `public/` :

```apache
<VirtualHost *:80>
    DocumentRoot "/chemin/vers/covoiturage/public"
    ServerName localhost

    <Directory "/chemin/vers/covoiturage/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Le fichier `public/.htaccess` redirige toutes les requêtes vers `index.php`.

#### Option B — Serveur PHP intégré (développement)

```bash
php -S localhost:4000 -t public
```

### 6. (Optionnel) Compiler le SCSS

```bash
npm install bootstrap
npx sass public/scss/app.scss public/css/app.css
```

Un fichier CSS déjà compilé est fourni dans `public/css/app.css`.

## Lancer les tests

```bash
./vendor/bin/phpunit
```

## Analyse statique

```bash
./vendor/bin/phpstan analyse
```

## Comptes de test

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@covoiturage.fr` | `password` |
| Utilisateur | `alexandre.martin@email.fr` | `password` |

> **Note :** En production, regénérez les mots de passe avec `password_hash()`.

## Structure du projet

```
covoiturage/
├── app/
│   ├── Controllers/        # Contrôleurs MVC
│   │   ├── Controller.php  # Contrôleur de base
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── TrajetController.php
│   │   └── AdminController.php
│   ├── Models/             # Modèles (accès BDD)
│   │   ├── Database.php    # Singleton PDO
│   │   ├── Model.php       # Modèle de base
│   │   ├── AgenceModel.php
│   │   ├── UserModel.php
│   │   └── TrajetModel.php
│   └── Views/              # Vues PHP
│       ├── layout/         # Header, footer, layout principal
│       ├── home/           # Page d'accueil
│       ├── auth/           # Connexion
│       ├── trajet/         # Création/modification de trajet
│       └── admin/          # Tableau de bord admin
├── config/
│   ├── app.php             # Configuration générale
│   └── database.php        # Configuration BDD
├── database/
│   ├── create.sql          # Création des tables
│   └── seed.sql            # Données initiales
├── public/
│   ├── index.php           # Front Controller
│   ├── .htaccess           # Réécriture URL Apache
│   ├── css/app.css         # CSS compilé
│   └── scss/app.scss       # Source SCSS
├── tests/                  # Tests PHPUnit
├── composer.json
├── phpunit.xml
└── phpstan.neon
```

## MLD (Modèle Logique de Données)

```
agences (id, nom)

utilisateurs (id, nom, prenom, telephone, email, mot_de_passe, role)

trajets (id, agence_depart_id #agences, agence_arrivee_id #agences,
         gdh_depart, gdh_arrivee, places_totales, places_disponibles,
         utilisateur_id #utilisateurs)
```

## Auteur

Développé dans le cadre d'un devoir CENEF — MVC PHP.
