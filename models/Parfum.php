<?php

class Parfum
{
    private $donnees;

    // contructeur
    public function __construct()
    {
        // données fictives en attendant le remplissage de la base "parfumerie"
        // à remplacer ensuite par : $this->db = Database::getInstance();
        $this->donnees = require __DIR__ . '/donneesFictives.php';
    }

    // méthode pour récupérer les listes de référence (familles, marques, eaux...)
    public function getReferences()
    {
        return [
            'familles' => $this->donnees['familles'],
            'marques' => $this->donnees['marques'],
            'eaux' => $this->donnees['eaux'],
            'fragrances' => $this->donnees['fragrances'],
            'contenances' => $this->donnees['contenances'],
        ];
    }

    // méthode pour récupérer tous les parfums
    public function getAllParfums()
    {
        $parfums = [];
        foreach (array_keys($this->donnees['parfums']) as $id) {
            $parfums[] = $this->getParfumById($id);
        }
        return $parfums;
    }

    // méthode pour récupérer un parfum par son ID
    public function getParfumById($id)
    {
        if (!isset($this->donnees['parfums'][$id])) {
            return false;
        }
        $parfum = $this->donnees['parfums'][$id];

        // ajout des libellés (ce que feront les jointures en SQL)
        $fragrances = [];
        foreach ($parfum['fragrances'] as $cle) {
            $fragrances[$cle] = $this->donnees['fragrances'][$cle];
        }
        $parfum['idParfum'] = (int) $id;
        $parfum['photo'] = $parfum['photo'] ?? null;
        $parfum['nomMarque'] = $this->donnees['marques'][$parfum['marque']];
        $parfum['nomFamille'] = $this->donnees['familles'][$parfum['famille']]['nom'];
        $parfum['nomEau'] = $this->donnees['eaux'][$parfum['eau']];
        $parfum['fragrances'] = $fragrances;
        $parfum['prixMin'] = min($parfum['prix']);
        return $parfum;
    }

    // méthode pour récupérer les autres parfums d'une même famille
    public function getParfumsByFamille($famille, $idExclu, $nombre = 4)
    {
        $parfums = [];
        foreach ($this->getAllParfums() as $parfum) {
            if ($parfum['famille'] === $famille && $parfum['idParfum'] !== $idExclu) {
                $parfums[] = $parfum;
            }
        }
        return array_slice($parfums, 0, $nombre);
    }

    // méthode pour récupérer les avis d'un parfum (du plus récent au plus ancien)
    public function getAvisByParfum($id)
    {
        return $this->donnees['avis'][$id] ?? [];
    }
}
