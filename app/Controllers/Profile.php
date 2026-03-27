<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\ProfileReferenceData;
use App\Models\EstablishmentModel;
use App\Models\ProfileCareerHistoryModel;
use App\Models\ProfileChildModel;
use App\Models\ProfileDegreeModel;
use App\Models\ProfileModel;
use App\Models\ProfileTrainingModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * User profile: full personnel form aligned with MINESEC identification sheet.
 */
class Profile extends BaseController
{
    private const MAX_UPLOAD_SIZE = 50 * 1024 * 1024;

    private const ALLOWED_PHOTO_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    /**
     * Display profile form.
     */
    public function index()
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to('/login');
        }

        $profileModel = new ProfileModel();
        $childModel = new ProfileChildModel();
        $degreeModel = new ProfileDegreeModel();
        $careerHistoryModel = new ProfileCareerHistoryModel();
        $trainingModel = new ProfileTrainingModel();
        $userModel = new UserModel();
        $referenceData = new ProfileReferenceData();
        $establishmentModel = new EstablishmentModel();

        $profile = $profileModel->where('user_id', $userId)->first();
        $user = $userModel->find($userId);
        $profileId = (int) ($profile['id'] ?? 0);
        $children = $profileId > 0 ? $childModel->where('profile_id', $profileId)->orderBy('id', 'ASC')->findAll() : [];
        $degrees = $profileId > 0 ? $degreeModel->where('profile_id', $profileId)->orderBy('id', 'ASC')->findAll() : [];
        $careerHistory = $profileId > 0 ? $careerHistoryModel->where('profile_id', $profileId)->orderBy('id', 'ASC')->findAll() : [];
        $trainings = $profileId > 0 ? $trainingModel->where('profile_id', $profileId)->orderBy('id', 'ASC')->findAll() : [];
        $completion = $profileModel->calculateCompletion($profile, $user, $children, $degrees, $careerHistory, $trainings);
        $referenceOptions = $referenceData->getOptions();
        $originRegion = old('region_origine', $profile['region_origine'] ?? '');

        return view('dashboard/profile', [
            'profile' => $profile,
            'user' => $user,
            'children' => $children,
            'degrees' => $degrees,
            'career_history' => $careerHistory,
            'trainings' => $trainings,
            'completion_percentage' => $completion['percentage'],
            'completion_checklist' => $completion['items'],
            'reference_options' => $referenceOptions,
            'origin_departments' => $referenceData->getDepartmentsForRegion($originRegion !== '' ? (string) $originRegion : null),
            'service_departments' => $referenceOptions['littoral_departments'],
            'establishments' => $establishmentModel->orderBy('nom', 'ASC')->findAll(),
        ]);
    }

    /**
     * Update profile and related collections.
     */
    public function update(): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to('/login');
        }

        $referenceData = new ProfileReferenceData();
        $options = $referenceData->getOptions();
        $rules = [
            'civilite' => 'required|in_list[' . implode(',', $options['civilites']) . ']',
            'sexe' => 'required|in_list[' . implode(',', $options['sexes']) . ']',
            'nom' => 'required|min_length[2]|max_length[100]',
            'prenom' => 'required|min_length[2]|max_length[100]',
            'date_naissance' => 'required|valid_date[Y-m-d]',
            'lieu_naissance' => 'required|max_length[150]',
            'region_origine' => 'required',
            'departement_origine' => 'required|max_length[100]',
            'telephone' => 'required|max_length[20]',
            'adresse_residence' => 'required|max_length[255]',
            'langue_enseignement' => 'required|in_list[' . implode(',', $options['teaching_languages']) . ']',
            'ethnie' => 'required|max_length[120]',
            'numero_cni' => 'required|max_length[60]',
            'numero_nui' => 'required|max_length[60]',
            'grade' => 'required|max_length[100]',
            'fonction' => 'required|max_length[150]',
            'structure_actuelle' => 'required|max_length[255]',
            'service_actuel' => 'required|max_length[255]',
            'region_service' => 'required|in_list[Littoral]',
            'departement_service' => 'required|in_list[' . implode(',', $options['littoral_departments']) . ']',
            'etablissement_id' => 'required|integer',
            'statut_matrimonial' => 'required|in_list[' . implode(',', $options['marital_statuses']) . ']',
            'nombre_enfants' => 'required|integer|greater_than_equal_to[0]',
            'nombre_conjoints' => 'required|integer|greater_than_equal_to[0]',
            'conjoint_minesec' => 'required|in_list[0,1]',
            'is_handicape' => 'required|in_list[0,1]',
            'has_declared_children' => 'required|in_list[0,1]',
            'categorie' => 'required|max_length[20]',
            'classe_echelon' => 'required|max_length[30]',
            'indice' => 'required|max_length[30]',
            'date_integration' => 'required|valid_date[Y-m-d]',
            'specialite_recrutement' => 'required|max_length[150]',
            'ecole_formation' => 'required|max_length[255]',
            'date_prise_service_poste_actuel' => 'required|valid_date[Y-m-d]',
            'anciennete_enseignement_ans' => 'required|integer|greater_than_equal_to[0]',
            'charge_horaire_hebdo' => 'required|integer|greater_than_equal_to[0]',
            'position_administrative' => 'required|max_length[150]',
            'has_training_history' => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $originRegion = (string) $this->request->getPost('region_origine');
        $originDepartment = (string) $this->request->getPost('departement_origine');
        if (! in_array($originDepartment, $referenceData->getDepartmentsForRegion($originRegion), true)) {
            return redirect()->back()->withInput()->with('error', lang('App.Profile.validation.origin_department'));
        }

        $selectedDisciplines = $referenceData->normalizeDisciplines($this->request->getPost('matieres_enseignees'));
        if ($selectedDisciplines === []) {
            return redirect()->back()->withInput()->with('error', lang('App.Profile.validation.disciplines'));
        }

        $profileModel = new ProfileModel();
        $childModel = new ProfileChildModel();
        $degreeModel = new ProfileDegreeModel();
        $careerHistoryModel = new ProfileCareerHistoryModel();
        $trainingModel = new ProfileTrainingModel();
        $userModel = new UserModel();
        $profile = $profileModel->where('user_id', $userId)->first();

        try {
            $photoName = $this->handlePhotoUpload();
        } catch (\RuntimeException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        $profileData = [
            'user_id' => $userId,
            'civilite' => $this->request->getPost('civilite'),
            'sexe' => $this->request->getPost('sexe'),
            'nom' => $this->request->getPost('nom'),
            'prenom' => $this->request->getPost('prenom'),
            'date_naissance' => $this->request->getPost('date_naissance'),
            'lieu_naissance' => $this->request->getPost('lieu_naissance'),
            'region_origine' => $originRegion,
            'departement_origine' => $originDepartment,
            'telephone' => $this->request->getPost('telephone'),
            'adresse_residence' => $this->request->getPost('adresse_residence'),
            'langue_enseignement' => $this->request->getPost('langue_enseignement'),
            'ethnie' => $this->request->getPost('ethnie'),
            'numero_cni' => $this->request->getPost('numero_cni'),
            'numero_nui' => $this->request->getPost('numero_nui'),
            'etablissement_id' => (int) $this->request->getPost('etablissement_id'),
            'grade' => $this->request->getPost('grade'),
            'fonction' => $this->request->getPost('fonction'),
            'structure_actuelle' => $this->request->getPost('structure_actuelle'),
            'service_actuel' => $this->request->getPost('service_actuel'),
            'region_service' => $this->request->getPost('region_service'),
            'departement_service' => $this->request->getPost('departement_service'),
            'statut_matrimonial' => $this->request->getPost('statut_matrimonial'),
            'nombre_enfants' => (int) $this->request->getPost('nombre_enfants'),
            'nombre_conjoints' => (int) $this->request->getPost('nombre_conjoints'),
            'conjoint_nom' => $this->nullableString($this->request->getPost('conjoint_nom')),
            'conjoint_fonction' => $this->nullableString($this->request->getPost('conjoint_fonction')),
            'conjoint_minesec' => (int) $this->request->getPost('conjoint_minesec'),
            'employeur_conjoint' => $this->nullableString($this->request->getPost('employeur_conjoint')),
            'arrondissement_residence_conjoint' => $this->nullableString($this->request->getPost('arrondissement_residence_conjoint')),
            'is_handicape' => (int) $this->request->getPost('is_handicape'),
            'has_declared_children' => (int) $this->request->getPost('has_declared_children'),
            'categorie' => $this->request->getPost('categorie'),
            'classe_echelon' => $this->request->getPost('classe_echelon'),
            'indice' => $this->request->getPost('indice'),
            'date_integration' => $this->request->getPost('date_integration'),
            'specialite_recrutement' => $this->request->getPost('specialite_recrutement'),
            'ecole_formation' => $this->request->getPost('ecole_formation'),
            'matieres_enseignees' => json_encode($selectedDisciplines, JSON_UNESCAPED_UNICODE),
            'disciplines' => json_encode($selectedDisciplines, JSON_UNESCAPED_UNICODE),
            'date_prise_service_poste_actuel' => $this->request->getPost('date_prise_service_poste_actuel'),
            'anciennete_enseignement_ans' => (int) $this->request->getPost('anciennete_enseignement_ans'),
            'charge_horaire_hebdo' => (int) $this->request->getPost('charge_horaire_hebdo'),
            'position_administrative' => $this->request->getPost('position_administrative'),
            'has_training_history' => (int) $this->request->getPost('has_training_history'),
            'departement' => $this->request->getPost('departement_service'),
        ];

        $db = db_connect();
        $db->transStart();

        if ($profile) {
            $profileId = (int) $profile['id'];
            $profileModel->update($profileId, $profileData);
        } else {
            $profileModel->insert($profileData);
            $profileId = (int) $profileModel->getInsertID();
        }

        $childModel->where('profile_id', $profileId)->delete();
        foreach ($this->normalizeChildren((array) $this->request->getPost('children')) as $child) {
            $childModel->insert($child + ['profile_id' => $profileId]);
        }

        $degreeModel->where('profile_id', $profileId)->delete();
        foreach ($this->normalizeDegrees((array) $this->request->getPost('degrees')) as $degree) {
            $degreeModel->insert($degree + ['profile_id' => $profileId]);
        }

        $careerHistoryModel->where('profile_id', $profileId)->delete();
        foreach ($this->normalizeCareerHistory((array) $this->request->getPost('career_history')) as $historyItem) {
            $careerHistoryModel->insert($historyItem + ['profile_id' => $profileId]);
        }

        $trainingModel->where('profile_id', $profileId)->delete();
        foreach ($this->normalizeTrainings((array) $this->request->getPost('trainings')) as $training) {
            $trainingModel->insert($training + ['profile_id' => $profileId]);
        }

        if ($photoName !== null) {
            $userModel->update($userId, ['photo' => $photoName]);
        }

        $freshProfile = $profileModel->find($profileId);
        $freshUser = $userModel->find($userId);
        $children = $childModel->where('profile_id', $profileId)->findAll();
        $degrees = $degreeModel->where('profile_id', $profileId)->findAll();
        $careerHistory = $careerHistoryModel->where('profile_id', $profileId)->findAll();
        $trainings = $trainingModel->where('profile_id', $profileId)->findAll();
        $completion = $profileModel->calculateCompletion($freshProfile, $freshUser, $children, $degrees, $careerHistory, $trainings);

        $userModel->update($userId, [
            'profile_completion_percentage' => $completion['percentage'],
            'profile_is_complete' => $completion['is_complete'] ? 1 : 0,
            'profile_review_status' => $completion['is_complete'] ? 'submitted' : 'draft',
        ]);

        $db->transComplete();
        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', lang('App.Profile.messages.save_error'));
        }

        session()->set([
            'profile_is_complete' => $completion['is_complete'] ? 1 : 0,
            'profile_completion_percentage' => $completion['percentage'],
            'profile_review_status' => $completion['is_complete'] ? 'submitted' : 'draft',
        ]);

        return redirect()->to('/dashboard/profile')->with('success', lang('App.Profile.messages.saved'));
    }

    /**
     * @param array<int|string, mixed> $rows
     *
     * @return array<int, array<string, mixed>>
     */
    private function normalizeChildren(array $rows): array
    {
        $items = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $name = trim((string) ($row['nom_complet'] ?? ''));
            if ($name === '') {
                continue;
            }

            $items[] = [
                'nom_complet' => $name,
                'date_naissance' => $this->nullableString($row['date_naissance'] ?? null),
                'lieu_naissance' => $this->nullableString($row['lieu_naissance'] ?? null),
                'autre_parent' => $this->nullableString($row['autre_parent'] ?? null),
                'prestations' => (int) (($row['prestations'] ?? '0') === '1'),
            ];
        }

        return $items;
    }

    /**
     * @param array<int|string, mixed> $rows
     *
     * @return array<int, array<string, mixed>>
     */
    private function normalizeDegrees(array $rows): array
    {
        $items = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['intitule'] ?? ''));
            if ($title === '') {
                continue;
            }

            $items[] = [
                'type_degree' => in_array((string) ($row['type_degree'] ?? ''), ['recrutement', 'entree_ens', 'autre'], true)
                    ? (string) $row['type_degree']
                    : 'autre',
                'intitule' => $title,
                'niveau' => $this->nullableString($row['niveau'] ?? null),
                'specialite' => $this->nullableString($row['specialite'] ?? null),
                'institution' => $this->nullableString($row['institution'] ?? null),
                'annee' => $this->nullableString($row['annee'] ?? null),
            ];
        }

        return $items;
    }

    /**
     * @param array<int|string, mixed> $rows
     *
     * @return array<int, array<string, mixed>>
     */
    private function normalizeCareerHistory(array $rows): array
    {
        $items = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $structure = trim((string) ($row['structure'] ?? ''));
            if ($structure === '') {
                continue;
            }

            $items[] = [
                'grade' => $this->nullableString($row['grade'] ?? null),
                'fonction' => $this->nullableString($row['fonction'] ?? null),
                'structure' => $structure,
                'date_prise_service' => $this->nullableString($row['date_prise_service'] ?? null),
                'numero_acte' => $this->nullableString($row['numero_acte'] ?? null),
            ];
        }

        return $items;
    }

    /**
     * @param array<int|string, mixed> $rows
     *
     * @return array<int, array<string, mixed>>
     */
    private function normalizeTrainings(array $rows): array
    {
        $items = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['intitule'] ?? ''));
            if ($title === '') {
                continue;
            }

            $items[] = [
                'intitule' => $title,
                'institution' => $this->nullableString($row['institution'] ?? null),
                'pays' => $this->nullableString($row['pays'] ?? null),
                'date_debut' => $this->nullableString($row['date_debut'] ?? null),
                'date_fin' => $this->nullableString($row['date_fin'] ?? null),
                'benefices_competences' => $this->nullableString($row['benefices_competences'] ?? null),
            ];
        }

        return $items;
    }

    private function handlePhotoUpload(): ?string
    {
        $file = $this->request->getFile('photo');
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (! $file->isValid()) {
            throw new \RuntimeException(lang('App.Profile.validation.photo_type'));
        }

        if ($file->getSize() > self::MAX_UPLOAD_SIZE) {
            throw new \RuntimeException(lang('App.Profile.validation.photo_size'));
        }

        $ext = strtolower((string) $file->getClientExtension());
        if (! in_array($ext, self::ALLOWED_PHOTO_EXTENSIONS, true)) {
            throw new \RuntimeException(lang('App.Profile.validation.photo_type'));
        }

        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads', $newName);

        return $newName;
    }

    private function nullableString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
