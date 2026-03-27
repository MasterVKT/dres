<?php

declare(strict_types=1);

namespace App\Libraries;

class ProfileReferenceData
{
    /**
     * Return normalized data sources for profile forms and validation.
     *
     * @return array<string, mixed>
     */
    public function getOptions(): array
    {
        $departmentsByRegion = $this->getDepartmentsByRegion();

        return [
            'civilites' => ['Monsieur', 'Madame', 'Mademoiselle'],
            'sexes' => ['M', 'F'],
            'teaching_languages' => ['Francais', 'Anglais', 'Bilingue'],
            'marital_statuses' => ['Celibataire', 'Marie(e)', 'Divorce(e)', 'Veuf(ve)', 'Separe(e)'],
            'boolean_choices' => [
                '1' => 'Oui',
                '0' => 'Non',
            ],
            'degree_types' => [
                'recrutement' => 'Diplome de recrutement',
                'entree_ens' => 'Diplome d entree ENS',
                'autre' => 'Autre diplome',
            ],
            'littoral_departments' => ['Wouri', 'Moungo', 'Sanaga-Maritime', 'Nkam'],
            'regions' => array_keys($departmentsByRegion),
            'departments_by_region' => $departmentsByRegion,
            'disciplines' => $this->getCanonicalDisciplines(),
        ];
    }

    /**
     * @return array<string, list<string>>
     */
    public function getDepartmentsByRegion(): array
    {
        return [
            'Adamawa' => ['Djerem', 'Faro-et-Deo', 'Mayo-Banyo', 'Mbere', 'Vina'],
            'Centre' => ['Haute-Sanaga', 'Lekie', 'Mbam-et-Inoubou', 'Mbam-et-Kim', 'Mefou-et-Afamba', 'Mefou-et-Akono', 'Mfoundi', 'Nyong-et-Kelle', 'Nyong-et-Mfoumou', 'Nyong-et-So o'],
            'East' => ['Boumba-et-Ngoko', 'Haut-Nyong', 'Kadey', 'Lom-et-Djerem'],
            'Far North' => ['Diamare', 'Logone-et-Chari', 'Mayo-Danay', 'Mayo-Kani', 'Mayo-Sava', 'Mayo-Tsanaga'],
            'Littoral' => ['Moungo', 'Nkam', 'Sanaga-Maritime', 'Wouri'],
            'North' => ['Benué', 'Faro', 'Mayo-Louti', 'Mayo-Rey'],
            'North-West' => ['Boyo', 'Bui', 'Donga-Mantung', 'Menchum', 'Mezam', 'Momo', 'Ngo-Ketunjia'],
            'South' => ['Dja-et-Lobo', 'Mvila', 'Ocean', 'Vallee-du-Ntem'],
            'South-West' => ['Fako', 'Kupe-Manengouba', 'Lebialem', 'Manyu', 'Meme', 'Ndian'],
            'West' => ['Bamboutos', 'Haut-Nkam', 'Hauts-Plateaux', 'Koung-Khi', 'Menoua', 'Mifi', 'Nde', 'Noun'],
        ];
    }

    /**
     * @return list<string>
     */
    public function getCanonicalDisciplines(): array
    {
        return [
            'Allemand',
            'Anglais',
            'Arabe',
            'Arts plastiques',
            'Biologie',
            'Bureautique',
            'Chimie',
            'Citoyennete et morale',
            'Comptabilite',
            'Dessin technique',
            'Economie',
            'Education a la citoyennete',
            'Education physique et sportive',
            'Espagnol',
            'Francais',
            'Geographie',
            'Histoire',
            'Informatique',
            'Langues et cultures camerounaises',
            'Litterature',
            'Mathematiques',
            'Musique',
            'Philosophie',
            'Physique',
            'Sciences de la vie et de la terre',
            'Sciences economiques et sociales',
            'Technologie',
        ];
    }

    /**
     * @param array<int, mixed>|string|null $values
     *
     * @return list<string>
     */
    public function normalizeDisciplines(array|string|null $values): array
    {
        if (is_string($values)) {
            $values = explode(',', $values);
        }

        if (! is_array($values)) {
            return [];
        }

        $allowed = $this->getCanonicalDisciplines();
        $allowedLookup = array_fill_keys($allowed, true);
        $normalized = [];

        foreach ($values as $value) {
            if (! is_string($value)) {
                continue;
            }

            $clean = trim($value);
            if ($clean === '' || ! isset($allowedLookup[$clean])) {
                continue;
            }

            $normalized[] = $clean;
        }

        return array_values(array_unique($normalized));
    }

    /**
     * @return list<string>
     */
    public function getDepartmentsForRegion(?string $region): array
    {
        if ($region === null || $region === '') {
            return [];
        }

        return $this->getDepartmentsByRegion()[$region] ?? [];
    }
}
