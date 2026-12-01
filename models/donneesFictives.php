<?php
// Données FICTIVES pour les maquettes : parfums, marques, prix et avis inventés.
// À supprimer quand les modèles liront la base « parfumerie ».

$parfum = fn (string $nom, string $marque, string $famille, string $eau, array $fragrances, array $prix, string $photo) =>
    compact('nom', 'marque', 'famille', 'eau', 'fragrances', 'prix', 'photo');

return [
    'familles' => [
        'ambree' => ['nom' => 'Ambrée', 'notes' => 'Vanille, résines, épices'],
        'aromatique' => ['nom' => 'Aromatique', 'notes' => 'Lavande, sauge, romarin'],
        'boisee' => ['nom' => 'Boisée', 'notes' => 'Cèdre, santal, vétiver'],
        'chypree' => ['nom' => 'Chyprée', 'notes' => 'Mousse de chêne, patchouli'],
        'florale' => ['nom' => 'Florale', 'notes' => "Rose, jasmin, fleur d'oranger"],
        'hesperidee' => ['nom' => 'Hespéridée', 'notes' => 'Bergamote, citron, mandarine'],
    ],

    'marques' => [
        'atelier-lune' => 'Atelier Lune',
        'casa-lumen' => 'Casa Lumen',
        'maison-seraph' => 'Maison Séraph',
        'oree' => 'Orée',
    ],

    'eaux' => [
        'cologne' => 'Eau de Cologne',
        'toilette' => 'Eau de toilette',
        'parfum' => 'Eau de parfum',
        'extrait' => 'Extrait de parfum',
    ],

    'fragrances' => [
        'benjoin' => 'Benjoin',
        'bergamote' => 'Bergamote',
        'cannelle' => 'Cannelle',
        'cedre' => 'Cèdre',
        'citron' => 'Citron',
        'fleur-oranger' => "Fleur d'oranger",
        'jasmin' => 'Jasmin',
        'lavande' => 'Lavande',
        'mandarine' => 'Mandarine',
        'mousse-chene' => 'Mousse de chêne',
        'patchouli' => 'Patchouli',
        'romarin' => 'Romarin',
        'rose' => 'Rose',
        'santal' => 'Santal',
        'sauge' => 'Sauge',
        'vanille' => 'Vanille',
        'vetiver' => 'Vétiver',
    ],

    'contenances' => [30, 50, 100],

    // identifiant => parfum ; les prix sont indexés par contenance en ml
    'parfums' => [
        1 => $parfum('Thé Blanc', 'atelier-lune', 'hesperidee', 'toilette', ['bergamote', 'citron'], [30 => 42, 50 => 58, 100 => 86], 'site/parfums/the-blanc.webp'),
        2 => $parfum("Nuit d'Ambre", 'maison-seraph', 'ambree', 'parfum', ['vanille', 'benjoin', 'cannelle'], [30 => 68, 50 => 96, 100 => 140], 'site/parfums/nuit-d-ambre.webp'),
        3 => $parfum('Cèdre Bleu', 'oree', 'boisee', 'parfum', ['cedre', 'vetiver'], [50 => 75, 100 => 110], 'site/parfums/cedre-bleu.webp'),
        4 => $parfum('Fleur de Néroli', 'casa-lumen', 'florale', 'cologne', ['fleur-oranger'], [50 => 35, 100 => 52], 'site/parfums/fleur-de-neroli.webp'),
        5 => $parfum('Santal Doré', 'atelier-lune', 'ambree', 'parfum', ['vanille', 'benjoin'], [30 => 72, 50 => 99, 100 => 145], 'site/parfums/santal-dore.webp'),
        6 => $parfum('Résine Claire', 'oree', 'ambree', 'toilette', ['benjoin'], [50 => 49, 100 => 72], 'site/parfums/resine-claire.webp'),
        7 => $parfum('Vanille Sèche', 'casa-lumen', 'ambree', 'parfum', ['vanille'], [30 => 58, 50 => 82], 'site/parfums/vanille-seche.webp'),
        8 => $parfum("Soir d'Épices", 'maison-seraph', 'ambree', 'extrait', ['cannelle', 'vanille'], [30 => 95, 50 => 135], 'site/parfums/soir-d-epices.webp'),
        9 => $parfum('Rose Pâle', 'maison-seraph', 'florale', 'parfum', ['rose', 'jasmin'], [30 => 64, 50 => 89, 100 => 128], 'site/parfums/rose-pale.webp'),
        10 => $parfum("Jasmin d'Été", 'oree', 'florale', 'toilette', ['jasmin'], [50 => 46, 100 => 68], 'site/parfums/jasmin-d-ete.webp'),
        11 => $parfum('Vétiver Gris', 'casa-lumen', 'boisee', 'toilette', ['vetiver'], [50 => 54, 100 => 79], 'site/parfums/vetiver-gris.webp'),
        12 => $parfum('Santal Nu', 'atelier-lune', 'boisee', 'extrait', ['santal', 'cedre'], [30 => 110, 50 => 158], 'site/parfums/santal-nu.webp'),
        13 => $parfum('Lavande Claire', 'oree', 'aromatique', 'cologne', ['lavande'], [100 => 32], 'site/parfums/lavande-claire.webp'),
        14 => $parfum('Sauge Marine', 'atelier-lune', 'aromatique', 'toilette', ['sauge', 'romarin'], [50 => 48, 100 => 70], 'site/parfums/sauge-marine.webp'),
        15 => $parfum('Mousse Noire', 'maison-seraph', 'chypree', 'parfum', ['mousse-chene', 'patchouli'], [30 => 82, 50 => 115, 100 => 165], 'site/parfums/mousse-noire.webp'),
        16 => $parfum('Bergamote Vive', 'casa-lumen', 'hesperidee', 'cologne', ['bergamote', 'mandarine'], [30 => 29, 100 => 55], 'site/parfums/bergamote-vive.webp'),
    ],

    // identifiant du parfum => avis, du plus récent au plus ancien
    'avis' => [
        2 => [
            ['pseudo' => 'Salma', 'dateAvis' => '2026-11-18', 'note' => 5, 'commentaire' => 'Chaud sans être lourd. La vanille arrive vite et la cannelle reste discrète. Il tient toute la journée.'],
            ['pseudo' => 'Karim', 'dateAvis' => '2026-11-05', 'note' => 4, 'commentaire' => 'Très agréable le soir. Un peu fort à mon goût pour le bureau.'],
            ['pseudo' => 'Léa', 'dateAvis' => '2026-10-27', 'note' => 5, 'commentaire' => "Je ne savais pas quoi choisir, la description des fragrances m'a aidée. Je suis ravie."],
        ],
    ],
];
