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
- Page Contact : formulaire (nom, e-mail, message) vérifié côté serveur ; rien n'est envoyé ni enregistré, faute de table prévue.

### Contraintes techniques

PHP natif en architecture MVC, front et back-office ; réécriture d'URL par `.htaccess` ; arborescence `core/`, `controllers/`, `models/`, `views/`, `public/` avec `index.php` à la racine (elle remplace celle du cahier des charges) ; interface avec Bootstrap, JavaScript possible ; base MySQL `parfumerie` ; mots de passe hachés avec `password_hash()`.

### Hors périmètre

Panier et commande. L'ancienne maquette montrait une icône de panier, mais le sujet n'exige qu'un catalogue.

### Questions ouvertes

- Choix du thème à faire valider par l'enseignant.

## Brand Commitments

- **Nom :** Maison Al Jazeera, monogramme « AJ ». « Al Jazeera » signifie « l'île » en arabe : un refuge où l'on prend le temps de trouver sa signature olfactive.
- **Slogan :** « L'art du parfum, une émotion intemporelle ».
- **Accroche :** « Plus qu'un parfum, une signature ».
- **Logo :** monogramme A et J à empattements, tracé en or. Il est conservé.
- **Valeurs :** élégance intemporelle (présentation sobre et raffinée, sans effet de mode), mixité, clarté, authenticité.
- **Charte graphique (validée le 30 novembre 2026, remplace celle du cahier des charges) :**
  - intention : épurée, dans l'esprit des grandes maisons de parfum, avec beaucoup d'espace ;
  - couleurs : blanc en fond, porcelaine `#F6F4F0` pour les blocs, champagne `#ECE3D3` pour les boutons et survols, graphite `#1F1D1A` pour les textes, or `#A88A55` réservé au monogramme ;
  - typographie : Cormorant Garamond fin pour les titres, Jost pour le texte, capitales espacées pour le nom de la maison et les étiquettes ; pas de calligraphie cursive ;
  - style : marbre, soie et fleurs blanches réservés aux photos ; boutons rectangulaires avec flèche.
- **Pages validées :** accueil, catalogue et fiche parfum.

## Evidence on Hand

- `Cahier-des-charges-Maison-Al-Jazeera.pdf` : cahier des charges. Son menu, sa charte graphique et sa mention de la maquette d'accueil précèdent les décisions ci-dessus.
- `models/donneesFictives.php` : parfums, prix et avis de démonstration, tous fictifs.
- `MLDR.docx`, `mcd_parfumerie (1).png`, `database/parfumerie.sql` : modèle et schéma des données.
- Logo AJ : `public/img/site/monogramme-aj.svg` (menu, pied de page et page La Maison).
- `public/img/site/` : visuels du site et photos des 16 parfums de démonstration (flacons et marques inventés). Les photos envoyées depuis le back-office restent dans `public/img/`, hors git.
- Absents, à ne pas inventer comme réels : photos de parfums réels, catalogue de produits, prix, avis clients. Toute donnée de démonstration doit être identifiée comme fictive.

## Product Principles

1. Aider à choisir avant de montrer : chaque écran rapproche le visiteur hésitant d'un parfum qui lui ressemble.
2. Rendre l'offre comparable : fiches complètes et prix lisibles par contenance.
3. Ne montrer que des avis réels, déposés par des utilisateurs inscrits.
4. S'adresser à toutes et à tous, sans cloison de genre.
5. Rester sobre et raffiné, sans effet de mode.
