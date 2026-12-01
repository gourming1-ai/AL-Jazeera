# Maison Al Jazeera – Catalogue de parfums

Application web PHP (architecture MVC) : catalogue multi-marques de parfums avec front public et back-office d'administration. Projet fictif réalisé en équipe de 4.

> *L'art du parfum, une émotion intemporelle.*

## Fonctionnalités

- **Front :** liste des parfums, fiche détaillée (contenances, prix, fragrances, avis), filtres, tri, recherche, pagination, inscription, connexion, avis.
- **Back-office :** CRUD des parfums, marques, familles, fragrances, types d'eau et contenances.

## Prérequis

- PHP 8.0 ou plus
- MySQL ou MariaDB
- Serveur Apache avec le module `mod_rewrite` activé (ex. XAMPP, WAMP, MAMP)

## Installation

1. Cloner le dépôt dans le dossier web du serveur (`C:\wamp64\www` avec WAMP) :
   ```
   git clone https://github.com/gourming1-ai/AL-Jazeera.git AlJazeeraDebut
   ```
2. Créer la base de données en important le script (il crée la base `parfumerie`) :
   - via phpMyAdmin : onglet *Importer*, fichier `database/parfumerie.sql`
   - ou en ligne de commande : `mysql -u root -p < database/parfumerie.sql`
3. Vérifier dans `core/config.php` que `ROOT` correspond au nom du dossier, et renseigner les identifiants de la base. Ne pas commiter de vrai mot de passe.
4. Vérifier que `mod_rewrite` est actif.
5. Ouvrir `http://localhost/AlJazeeraDebut`. L'adresse `http://localhost/AlJazeeraDebut/test` vérifie la connexion à la base.

L'accueil, le catalogue et les fiches utilisent pour l'instant des données fictives (`models/donneesFictives.php`).

## Adresses

Le routeur lit l'adresse sous la forme `/contrôleur/méthode/paramètre` :

| Page | Adresse |
|---|---|
| Accueil | `/` |
| Liste des parfums | `/parfum/getAllParfums` |
| Fiche d'un parfum | `/parfum/getParfumById/2` |
| La Maison | `/maison` |
| Contact | `/contact` |
| Mon compte | `/compte` |
| Se connecter | `/compte/connexion` |
| Créer un compte | `/compte/inscription` |

## Structure du dépôt

```
index.php        point d'entrée : charge Autoload.php et lance le routeur
Autoload.php     chargement automatique des classes
.htaccess        réécriture d'URL
core/            config.php, Database.php, Router.php
controllers/     contrôleurs (C)
models/          modèles et accès à la base (M)
views/           vues (V) : includes/ (template commun), home/, parfums/
public/          css/, js/, img/
database/        parfumerie.sql
```

## Organisation de l'équipe

- Branches : `main` (stable, rendue), `develop` (intégration), `feature/<nom>` par fonctionnalité, `fix/<nom>` pour les corrections.
- Aucun commit direct sur `main` ni `develop` : on passe par une pull request relue par un autre membre.
- Commits au format `type: message` (`feat`, `fix`, `docs`, `style`, `refactor`, `test`).
- Suivi des tâches : tableau Trello « Maison Al Jazeera – Catalogue parfums ».

## Compte administrateur

À créer après l'import : insérer un utilisateur avec `role = 'admin'` et un mot de passe haché avec `password_hash()`.

## Équipe

À compléter : noms des 4 membres.
