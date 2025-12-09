# Glow Shoes & Bags – Application de gestion de produits

Application Laravel permettant de gérer une boutique de chaussures et sacs (“Glow Shoes & Bags”) avec :

- Tableau de bord personnalisé pour le vendeur
- Gestion complète des produits (ajout, liste, modification, suppression)
- Téléversement et affichage des images
- Boutique publique pour présenter les produits
- Fenêtre (modal) de statistiques accessible via un bouton dédié

---

## 1. Présentation du projet

Ce projet est une mini application e-commerce développée avec **Laravel** (Jetstream / Blade), pensée pour une boutique de mode orientée :

> **Chaussures et sacs** – Glow Shoes & Bags

Depuis un espace sécurisé (après connexion), l’utilisateur peut :

- Accéder à un **tableau de bord** avec un en-tête personnalisé :  
  _« Bienvenue dans votre boutique Glow Shoes & Bags »_
- Voir ses **produits récents** sous forme de cartes :
  - Images alignées en grille
  - 3 produits par ligne sur grand écran
  - 2 par ligne sur tablette
  - 1 par ligne sur mobile
- Gérer ses produits :
  - Créer (nom, prix, détails, image)
  - Modifier
  - Supprimer
  - Consulter les détails
- Accéder à une **boutique publique** pour afficher les produits comme un catalogue
- Consulter des **statistiques** via un bouton “Statistiques” (dans l’en-tête) qui ouvre une **fenêtre modale** :
  - Nombre total de produits
  - Prix moyen
  - Produit le moins cher
  - Produit le plus cher

Les images sont stockées dans `storage/app/public/products` et exposées via `public/storage`.

---

## 2. Fonctionnalités principales

- Authentification utilisateur (Jetstream / Laravel)
- Tableau de bord avec design moderne (dégradé orange/rose)
- Boutons rapides dans l’en-tête :
  - **Ajouter un produit**
  - **Voir tous mes produits**
  - **Visiter la boutique**
  - **Statistiques** (ouvre une modale)
- Grille de produits récents sur le dashboard (cartes avec image, nom, prix, description, actions)
- Pages de gestion des produits :
  - Liste des produits
  - Formulaire de création
  - Formulaire d’édition
  - Détails d’un produit
- Téléversement d’images (upload dans `storage/app/public` via `storage:link`)
- Modal de statistiques accessible **uniquement via le bouton** (pas de bloc stats permanent sur la page)

---

## 3. Prérequis

Avant d’installer le projet, il faut disposer de :

- **PHP** ≥ 8.1  
- **Composer**
- **MySQL** (ou SGBD compatible)
- **Node.js & npm**
- **Git** ( recommandé)

---

## 4. Installation

### 4.1. Récupérer le projet

```bash
git clone <URL_DU_PROJET_GIT>
cd <dossier_du_projet>

### 4.2. Installer les dépendances PHP
composer install

### 4.3. Installer les dépendances front (CSS / JS)
npm install

Pour compiler les assets :
    En développement :
        npm run dev
    En production :
        npm run build
### 4.4. Configurer l’environnement
    cp .env.example .env

modifier le fichier .env
    APP_NAME="Glow Shoes & Bags"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_produits
DB_USERNAME=root
DB_PASSWORD=

Generer la cle 
    php artisan key:generate

### 4.5. Créer la base de données & lancer les migrations
lancer les migration
    php artisan migrate
un seeder pour un produit de test
    php artisan migrate --seed
### 4.6. Activer l’accès aux images (storage)
    php artisan storage:link
### 4.7. Lancer le serveur de développement
    php artisan serve

## 5. Utilisation

### 5.1. Authentification

Accéder à /register pour créer un compte.

Se connecter via /login.

Une fois connecté, l’utilisateur arrive sur le :

##3 5.2. Tableau de bord

En-tête avec le message :
« Bienvenue dans votre boutique Glow Shoes & Bags »

Affichage du nombre de produits actifs

Boutons d’action :

Ajouter un produit : ouvre le formulaire de création

Voir tous mes produits : liste complète des produits

Visiter la boutique : vue publique des produits

Statistiques : ouvre une fenêtre modale avec :

Produits total

Prix moyen

Produit le moins cher

Produit le plus cher

Section Mes produits récents :

Grille de cartes (3 par ligne sur grand écran)

Chaque carte contient :

Image du produit (hauteur fixe, object-fit: cover)

Prix dans un badge

Nom (tronqué si trop long)

Description courte

Actions : Voir / Modifier

## 6. Structure principale du code

app/Models/Product.php
Modèle Eloquent représentant un produit.

app/Models/User.php
Modèle utilisateur avec relation hasMany(Product::class).

app/Http/Controllers/ProductController.php
Contrôleur CRUD pour les produits (index, create, store, show, edit, update, destroy).

app/Http/Controllers/HomeController.php (ou équivalent)
Contrôleur du tableau de bord (récupération des produits récents, stats, etc.).

resources/views/dashboard.blade.php
Vue du tableau de bord (en-tête Glow Shoes & Bags, produits récents, modal statistiques).

resources/views/products/*.blade.php
Vues pour :

index.blade.php : liste des produits

create.blade.php : formulaire d’ajout

edit.blade.php : formulaire de modification

show.blade.php : détails d’un produit

routes/web.php
Déclaration des routes, notamment :

Route::resource('products', ProductController::class);

Route du dashboard

Route de la boutique publique

## 7. Améliorations possibles

Gestion des catégories (chaussures, sacs, accessoires, etc.)

Filtrage et recherche avancée des produits

Système de rôles (administrateur, vendeur, simple utilisateur)

Panier et commandes (pour transformer en vrai e-commerce)

Internationalisation (FR / EN)

Ajout de graphiques pour les statistiques (par exemple avec Chart.js)





c:\Users\hp\Pictures\Camera Roll\dash1.png



![alt text](dash2.png)
![alt text](product1.png)
![alt text](ajoutprod.png)