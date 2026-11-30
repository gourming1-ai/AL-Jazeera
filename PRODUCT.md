# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Visiteur hésitant (prioritaire).** Il ne sait pas quel parfum choisir et ne peut pas le sentir à l'écran. Il s'appuie sur les familles olfactives, les fragrances, les fiches détaillées et les avis. Quand un choix de design oblige à trancher, il passe en premier.
- **Autres visiteurs.** Tous les profils : femmes, hommes, mixte, débutants et connaisseurs. Ils consultent le catalogue et les fiches sans compte.
- **Client.** Visiteur inscrit et connecté, qui peut en plus donner un avis.
- **Administrateur.** Gère le catalogue depuis le back-office, sans toucher à la base de données.

## Product Purpose

Maison Al Jazeera est une entreprise fictive qui édite un catalogue en ligne de parfums de plusieurs marques, dans l'esprit d'une grande parfumerie. Le site permet de parcourir, filtrer et découvrir les parfums, et à l'administrateur de les gérer.

Mission : aider chacun à trouver le parfum qui lui ressemble, en rendant l'offre claire, comparable et accessible.

C'est un projet d'étude réalisé par une équipe de quatre étudiants.

## Positioning

Des parfums de plusieurs marques réunis dans un catalogue clair, classé par famille olfactive, fragrance, type d'eau et contenance, avec des avis déposés par des utilisateurs inscrits.

## Operating Context

- Parcours visiteur : accueil, catalogue, fiche parfum, sans compte. Pour donner un avis, il se connecte ou s'inscrit, puis revient à la fiche.
- Parcours administrateur : connexion, tableau de bord, liste d'une entité, puis création, modification ou suppression.
- Menu : Accueil, Parfums, La Maison, Contact, avec recherche et accès au compte. La page « L'Univers » est retirée.
- Pages prévues : accueil, catalogue, fiche parfum, La Maison, Contact, inscription et connexion, formulaire d'avis sur la fiche, tableau de bord du back-office, listes et formulaires du back-office.
- Livrables : cahier des charges, lien GitHub, copies du Trello ou Notion, guide technique, guide utilisateur et cahier de recette du projet d'un autre groupe.

## Capabilities and Constraints

### Fonctionnalités obligatoires

- Liste des parfums : photo, nom, marque et prix « à partir de ».
- Fiche parfum : image, contenances et prix, fragrances et avis.
- Back-office : CRUD des parfums, marques, familles, fragrances, types d'eau et contenances.

### Fonctionnalités optionnelles

Filtres (marque, famille, type d'eau, fragrance, contenance), tri par nom ou prix, pagination, recherche par nom, inscription et connexion, avis (note de 1 à 5 et commentaire), modération des avis.

### Règles de gestion

- Un parfum a une seule marque, une seule famille et un seul type d'eau.
- Le prix dépend de la contenance.
- Un client donne au plus un avis par parfum.
- Un parfum a au moins une fragrance ; l'application doit l'imposer.
- Les fragrances d'un parfum devraient appartenir à sa famille ; l'application le contrôle.
- La photo d'un parfum est facultative.

### Contraintes techniques

PHP natif en architecture MVC, front et back-office ; réécriture d'URL par `.htaccess` ; `public/` comme seule racine web ; interface avec Bootstrap, JavaScript possible ; base MySQL `parfumerie` ; mots de passe hachés avec `password_hash()`.

### Hors périmètre

Panier et commande. L'ancienne maquette montrait une icône de panier, mais le sujet n'exige qu'un catalogue.

### Questions ouvertes

- Contenu et fonctionnement de la page Contact.
- Choix du thème à faire valider par l'enseignant.

## Brand Commitments

- **Nom :** Maison Al Jazeera, monogramme « AJ ». « Al Jazeera » signifie « l'île » en arabe : un refuge où l'on prend le temps de trouver sa signature olfactive.
- **Slogan :** « L'art du parfum, une émotion intemporelle ».
- **Accroche :** « Plus qu'un parfum, une signature ».
- **Logo :** monogramme A et J à empattements, tracé en or. Il est conservé.
- **Valeurs :** élégance intemporelle (présentation sobre et raffinée, sans effet de mode), mixité, clarté, authenticité.
- **Charte graphique, obligatoire en entier :**
  - couleurs : beige crème en fond, or pour les titres et filets, brun foncé pour les boutons et les textes ;
  - typographie : capitales serif espacées pour les titres, calligraphie cursive pour le nom de la maison ;
  - style : marbre, soie et fleurs blanches en arrière-plan, boutons rectangulaires avec flèche.
- **Ancienne maquette d'accueil :** l'équipe n'en est plus satisfaite. La mise en page est à refaire dans le cadre de la charte.

## Evidence on Hand

- `Cahier-des-charges-Maison-Al-Jazeera.pdf` : cahier des charges. Son menu et sa mention de la maquette d'accueil précèdent les décisions ci-dessus.
- `MLDR.docx`, `mcd_parfumerie (1).png`, `database/parfumerie.sql` : modèle et schéma des données.
- Logo AJ : disponible hors du dépôt, fichier à ajouter.
- Absents, à ne pas inventer comme réels : photos de parfums, catalogue de produits, prix, avis clients. Toute donnée de démonstration doit être identifiée comme fictive.

## Product Principles

1. Aider à choisir avant de montrer : chaque écran rapproche le visiteur hésitant d'un parfum qui lui ressemble.
2. Rendre l'offre comparable : fiches complètes et prix lisibles par contenance.
3. Ne montrer que des avis réels, déposés par des utilisateurs inscrits.
4. S'adresser à toutes et à tous, sans cloison de genre.
5. Rester sobre et raffiné, sans effet de mode.
