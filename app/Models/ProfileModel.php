<?php

declare(strict_types=1);

namespace App\Models;

use App\Libraries\ProfileReferenceData;
use CodeIgniter\Model;

class ProfileModel extends Model
{
    protected $table         = 'profiles';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'user_id',
        'civilite',
        'sexe',
        'nom',
        'prenom',
        'date_naissance',
        'lieu_naissance',
        'region_origine',
        'departement_origine',
        'telephone',
        'adresse_residence',
        'langue_enseignement',
        'ethnie',
        'numero_cni',
        'numero_nui',
        'etablissement_id',
        'grade',
        'fonction',
        'structure_actuelle',
        'service_actuel',
        'region_service',
        'departement_service',
        'statut_matrimonial',
        'nombre_enfants',
        'nombre_conjoints',
        'conjoint_nom',
        'conjoint_fonction',
        'conjoint_minesec',
        'employeur_conjoint',
        'arrondissement_residence_conjoint',
        'is_handicape',
        'has_declared_children',
        'categorie',
        'classe_echelon',
        'indice',
        'date_integration',
        'specialite_recrutement',
        'ecole_formation',
        'matieres_enseignees',
        'date_prise_service_poste_actuel',
        'anciennete_enseignement_ans',
        'charge_horaire_hebdo',
        'position_administrative',
        'has_training_history',
        'disciplines',
        'departement',
    ];
    protected $returnType = 'array';

    /**
     * Return normalized disciplines for a given user profile.
     *
     * @return list<string>
     */
    public function getDisciplinesByUserId(int $userId): array
    {
        $profile = $this->builder()
            ->where('user_id', $userId)
            ->limit(1)
            ->get()
            ->getRowArray();
        if (! is_array($profile)) {
            return [];
        }

        $raw = $profile['matieres_enseignees'] ?? $profile['disciplines'] ?? null;
        if ($raw === null || $raw === '') {
            return [];
        }

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $this->normalizeDisciplineList($decoded);
            }

            return $this->normalizeDisciplineList(explode(',', $raw));
        }

        if (is_array($raw)) {
            return $this->normalizeDisciplineList($raw);
        }

        return [];
    }

    /**
     * @param array<int, mixed> $values
     *
     * @return list<string>
     */
    private function normalizeDisciplineList(array $values): array
    {
        return (new ProfileReferenceData())->normalizeDisciplines($values);
    }

    /**
     * Build checklist and percentage for one profile record.
     *
     * @param array<string, mixed>|null $profile
     * @param array<string, mixed>|null $user
     * @param array<int, array<string, mixed>> $children
     * @param array<int, array<string, mixed>> $degrees
     * @param array<int, array<string, mixed>> $careerHistory
     * @param array<int, array<string, mixed>> $trainings
     *
     * @return array{percentage:int,is_complete:bool,status:string,items:array<string,bool>}
     */
    public function calculateCompletion(
        ?array $profile,
        ?array $user,
        array $children,
        array $degrees,
        array $careerHistory,
        array $trainings
    ): array {
        $disciplines = $profile !== null ? $this->getDisciplinesFromProfile($profile) : [];
        $identityComplete = $profile !== null
            && $this->hasValues($profile, [
                'civilite',
                'sexe',
                'nom',
                'prenom',
                'date_naissance',
                'lieu_naissance',
                'region_origine',
                'departement_origine',
                'telephone',
                'adresse_residence',
                'langue_enseignement',
                'ethnie',
                'numero_cni',
                'numero_nui',
            ]);
        $currentPostComplete = $profile !== null
            && $this->hasValues($profile, [
                'grade',
                'fonction',
                'structure_actuelle',
                'service_actuel',
                'region_service',
                'departement_service',
                'etablissement_id',
            ]);
        $familyComplete = $profile !== null
            && $this->hasValues($profile, [
                'statut_matrimonial',
                'nombre_enfants',
                'nombre_conjoints',
                'conjoint_minesec',
                'is_handicape',
                'has_declared_children',
            ]);
        $administrativeComplete = $profile !== null
            && $this->hasValues($profile, [
                'categorie',
                'classe_echelon',
                'indice',
                'date_integration',
                'specialite_recrutement',
                'ecole_formation',
                'date_prise_service_poste_actuel',
                'anciennete_enseignement_ans',
                'charge_horaire_hebdo',
                'position_administrative',
            ]);
        $childrenSectionComplete = $profile !== null && (
            (int) ($profile['has_declared_children'] ?? -1) === 0
            || ($children !== [] && (int) ($profile['nombre_enfants'] ?? 0) >= 1)
        );
        $trainingsSectionComplete = $profile !== null && (
            (int) ($profile['has_training_history'] ?? -1) === 0
            || ($trainings !== [])
        );
        $degreeSectionComplete = $this->hasRequiredDegrees($degrees);
        $careerSectionComplete = $careerHistory !== [];

        $items = [
            'photo' => ! empty($user['photo']),
            'identity' => $identityComplete,
            'current_post' => $currentPostComplete,
            'family' => $familyComplete,
            'administrative' => $administrativeComplete,
            'disciplines' => $disciplines !== [],
            'degrees' => $degreeSectionComplete,
            'career' => $careerSectionComplete,
            'children' => $childrenSectionComplete,
            'trainings' => $trainingsSectionComplete,
        ];

        $completedCount = count(array_filter($items, static fn (bool $done): bool => $done));
        $totalCount = count($items);
        $percentage = (int) floor(($completedCount / max(1, $totalCount)) * 100);
        $isComplete = $completedCount === $totalCount;

        return [
            'percentage' => $isComplete ? 100 : $percentage,
            'is_complete' => $isComplete,
            'status' => $isComplete ? 'submitted' : 'draft',
            'items' => $items,
        ];
    }

    /**
     * @param array<string, mixed> $profile
     *
     * @return list<string>
     */
    public function getDisciplinesFromProfile(array $profile): array
    {
        $raw = $profile['matieres_enseignees'] ?? $profile['disciplines'] ?? null;
        if ($raw === null || $raw === '') {
            return [];
        }

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $this->normalizeDisciplineList($decoded) : $this->normalizeDisciplineList(explode(',', $raw));
        }

        return is_array($raw) ? $this->normalizeDisciplineList($raw) : [];
    }

    /**
     * @param array<string, mixed> $values
     * @param list<string> $fields
     */
    private function hasValues(array $values, array $fields): bool
    {
        foreach ($fields as $field) {
            $value = $values[$field] ?? null;
            if ($value === null || $value === '') {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array<int, array<string, mixed>> $degrees
     */
    private function hasRequiredDegrees(array $degrees): bool
    {
        $hasRecruitment = false;
        $hasEnsEntry = false;

        foreach ($degrees as $degree) {
            $type = (string) ($degree['type_degree'] ?? '');
            if ($type === 'recrutement') {
                $hasRecruitment = true;
            }

            if ($type === 'entree_ens') {
                $hasEnsEntry = true;
            }
        }

        return $hasRecruitment || $hasEnsEntry;
    }
}
