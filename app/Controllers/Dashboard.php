<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\AudienceRequestModel;
use App\Models\CommentModel;
use App\Models\DossierTrackingModel;
use App\Models\EstablishmentModel;
use App\Models\EventModel;
use App\Models\FileDepositModel;
use App\Models\ForumPostModel;
use App\Models\ForumTopicModel;
use App\Models\IdeaModel;
use App\Models\ProfileModel;
use App\Models\ResourceDownloadModel;
use App\Models\ResourceModel;
use App\Models\TrainingEnrollmentModel;
use App\Models\TrainingModuleModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Personal dashboard by role (teacher, inspector, service personnel, admin).
 */
class Dashboard extends BaseController
{
    private const MAX_UPLOAD_SIZE = 50 * 1024 * 1024;

    private const ALLOWED_INSPECTOR_RESOURCE_MIMES = [
        'pdf'  => ['application/pdf', 'application/x-pdf'],
        'doc'  => ['application/msword', 'application/octet-stream'],
        'docx' => [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/octet-stream',
        ],
        'jpg'  => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png'  => ['image/png'],
        'gif'  => ['image/gif'],
        'mp4'  => ['video/mp4', 'application/mp4'],
        'mp3'  => ['audio/mpeg', 'audio/mp3'],
        'zip'  => ['application/zip', 'application/x-zip-compressed', 'multipart/x-zip', 'application/octet-stream'],
    ];

    private const ALLOWED_PERSONNEL_RESOURCE_MIMES = [
        'pdf'  => ['application/pdf', 'application/x-pdf'],
        'doc'  => ['application/msword', 'application/octet-stream'],
        'docx' => [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/octet-stream',
        ],
        'xls'  => ['application/vnd.ms-excel', 'application/octet-stream'],
        'xlsx' => [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip',
            'application/octet-stream',
        ],
        'jpg'  => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png'  => ['image/png'],
        'zip'  => ['application/zip', 'application/x-zip-compressed', 'multipart/x-zip', 'application/octet-stream'],
    ];

    private const LEVEL_OPTIONS = [
        '6e',
        '5e',
        '4e',
        '3e',
        '2nde',
        '1ere',
        'Terminale',
    ];

    /**
     * Display role-adapted dashboard.
     */
    public function index()
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to('/login');
        }

        $role       = (string) (session()->get('role') ?? '');
        $commonData = $this->buildCommonDashboardData($userId);

        if ($role === 'inspecteur') {
            $inspectorData = $this->getInspectorDashboardData($userId, false);

            return view('dashboard/inspecteur', array_merge($commonData, $inspectorData));
        }

        if ($role === 'personnel') {
            return view('dashboard/enseignant', $commonData);
        }

        if ($role === 'service_personnel') {
            $personnelData = $this->getServicePersonnelDashboardData($userId);

            return view('dashboard/service_personnel', array_merge($commonData, $personnelData));
        }

        if ($role === 'admin') {
            $adminData = $this->getAdminWorkspaceData($userId);

            return view('dashboard/admin', array_merge($commonData, $adminData));
        }

        return view('dashboard/index', [
            'downloads'        => $commonData['downloads_count'],
            'my_modules'       => $commonData['completed_modules'],
            'recent_resources' => $commonData['recent_resources'],
            'events'           => $commonData['upcoming_events'],
            'ideas'            => $commonData['published_ideas'],
            'chart_labels'     => $commonData['chart_labels'],
            'chart_data'       => $commonData['chart_data'],
        ]);
    }

    /**
     * Handle disciplinary resource upload from inspector workspace.
     */
    public function uploadInspectorResource(): RedirectResponse
    {
        $isAdmin = $this->assertInspectorRole();
        $userId  = (int) (session()->get('user_id') ?? 0);

        $rules = [
            'title'       => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[2000]',
            'discipline'  => 'required|max_length[100]',
            'niveau'      => 'permit_empty|max_length[50]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $discipline = trim((string) $this->request->getPost('discipline'));
        $disciplines = (new ProfileModel())->getDisciplinesByUserId($userId);
        if (! $isAdmin && ($disciplines === [] || ! in_array($discipline, $disciplines, true))) {
            return redirect()->back()->withInput()->with('error', lang('App.Dashboard.Inspector.errors.discipline_scope'));
        }

        $uploadResult = $this->collectUploadedResourceFiles(
            self::ALLOWED_INSPECTOR_RESOURCE_MIMES,
            'App.Dashboard.Inspector.errors'
        );
        if ($uploadResult['error'] !== null) {
            return redirect()->back()->withInput()->with('error', $uploadResult['error']);
        }

        $resourceModel = new ResourceModel();
        $resourceModel->insert([
            'type'         => 'disciplinary',
            'title'        => (string) $this->request->getPost('title'),
            'description'  => $this->request->getPost('description') ?: null,
            'discipline'   => $discipline,
            'niveau'       => $this->request->getPost('niveau') ?: null,
            'files'        => json_encode($uploadResult['files'], JSON_UNESCAPED_UNICODE),
            'uploaded_by'  => $userId,
            'is_published' => 1,
        ]);

        return redirect()->to('/dashboard')->with('success', lang('App.Dashboard.Inspector.success.resource_uploaded'));
    }

    /**
     * Moderate one disciplinary comment (approve/reject) from inspector workspace.
     */
    public function moderateInspectorComment(int $commentId): RedirectResponse
    {
        $isAdmin  = $this->assertInspectorRole();
        $userId   = (int) (session()->get('user_id') ?? 0);
        $decision = (string) $this->request->getPost('decision');
        if (! in_array($decision, ['approve', 'reject'], true)) {
            return redirect()->back()->with('error', lang('App.Dashboard.Inspector.errors.invalid_decision'));
        }

        $commentModel = new CommentModel();
        $comment      = $commentModel->getWithResource($commentId);
        if (! is_array($comment) || (string) ($comment['type'] ?? '') !== 'disciplinary') {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $isAdmin) {
            $disciplines = (new ProfileModel())->getDisciplinesByUserId($userId);
            $resourceDiscipline = (string) ($comment['discipline'] ?? '');
            if ($disciplines === [] || ! in_array($resourceDiscipline, $disciplines, true)) {
                throw PageNotFoundException::forPageNotFound();
            }
        }

        if ($decision === 'approve') {
            $commentModel->update($commentId, ['is_moderated' => 1]);

            return redirect()->back()->with('success', lang('App.Dashboard.Inspector.success.comment_approved'));
        }

        $commentModel->delete($commentId);

        return redirect()->back()->with('success', lang('App.Dashboard.Inspector.success.comment_rejected'));
    }

    /**
     * Create a training module from inspector workspace.
     */
    public function createInspectorModule(): RedirectResponse
    {
        $this->assertInspectorRole();
        $userId = (int) (session()->get('user_id') ?? 0);

        $rules = [
            'title'            => 'required|min_length[3]|max_length[255]',
            'description'      => 'permit_empty|max_length[2000]',
            'objectives'       => 'permit_empty|max_length[4000]',
            'content'          => 'required',
            'duration_minutes' => 'permit_empty|integer|greater_than_equal_to[0]',
            'quiz'             => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $quizResult = $this->normalizeQuizPayload((string) $this->request->getPost('quiz'));
        if ($quizResult['error'] !== null) {
            return redirect()->back()->withInput()->with('error', $quizResult['error']);
        }

        $trainingModuleModel = new TrainingModuleModel();
        $trainingModuleModel->insert([
            'title'            => (string) $this->request->getPost('title'),
            'description'      => $this->request->getPost('description') ?: null,
            'objectives'       => $this->request->getPost('objectives') ?: null,
            'content'          => (string) $this->request->getPost('content'),
            'quiz'             => json_encode($quizResult['quiz'], JSON_UNESCAPED_UNICODE),
            'created_by'       => $userId,
            'duration_minutes' => $this->request->getPost('duration_minutes') ?: null,
        ]);

        return redirect()->to('/dashboard')->with('success', lang('App.Dashboard.Inspector.success.module_created'));
    }

    /**
     * Upload administrative resource from service personnel workspace.
     */
    public function uploadPersonnelResource(): RedirectResponse
    {
        $this->assertServicePersonnelRole();
        $userId = (int) (session()->get('user_id') ?? 0);

        $rules = [
            'title'       => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[2000]',
            'niveau'      => 'permit_empty|max_length[50]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $uploadResult = $this->collectUploadedResourceFiles(
            self::ALLOWED_PERSONNEL_RESOURCE_MIMES,
            'App.Dashboard.Personnel.errors'
        );
        if ($uploadResult['error'] !== null) {
            return redirect()->back()->withInput()->with('error', $uploadResult['error']);
        }

        $resourceModel = new ResourceModel();
        $resourceModel->insert([
            'type'         => 'administrative',
            'title'        => (string) $this->request->getPost('title'),
            'description'  => $this->request->getPost('description') ?: null,
            'discipline'   => null,
            'niveau'       => $this->request->getPost('niveau') ?: null,
            'files'        => json_encode($uploadResult['files'], JSON_UNESCAPED_UNICODE),
            'uploaded_by'  => $userId,
            'is_published' => 1,
        ]);

        return redirect()->to('/dashboard')->with('success', lang('App.Dashboard.Personnel.success.resource_uploaded'));
    }

    /**
     * Build common dashboard data for all connected roles.
     *
     * @return array<string, mixed>
     */
    private function buildCommonDashboardData(int $userId): array
    {
        $downloadModel    = new ResourceDownloadModel();
        $enrollmentModel  = new TrainingEnrollmentModel();
        $resourceModel    = new ResourceModel();
        $eventModel       = new EventModel();
        $ideaModel        = new IdeaModel();
        $depositModel     = new FileDepositModel();
        $topicModel       = new ForumTopicModel();
        $postModel        = new ForumPostModel();

        $monthlySeries = $this->buildMonthlyDownloadSeries($downloadModel, $userId);
        $displayName   = $this->getDisplayName($userId);

        $contributions = $ideaModel->countByUser($userId)
            + $topicModel->countByAuthor($userId)
            + $postModel->countByAuthor($userId);

        return [
            'display_name'        => $displayName,
            'downloads_count'     => $downloadModel->countByUser($userId),
            'completed_modules'   => $enrollmentModel->countCompletedByUser($userId),
            'enrollments'         => $enrollmentModel->getByUserWithModuleTitles($userId, 8),
            'deposits_count'      => $depositModel->countByUser($userId),
            'recent_deposits'     => $depositModel->getRecentByUser($userId, 8),
            'contributions_count' => $contributions,
            'recent_resources'    => $resourceModel->getLatestPublished(8),
            'upcoming_events'     => $eventModel->getUpcoming(6),
            'published_ideas'     => $ideaModel->getLatestPublished(6),
            'chart_labels'        => $monthlySeries['labels'],
            'chart_data'          => $monthlySeries['data'],
        ];
    }

    /**
     * Build inspector-only dashboard data.
     *
     * @return array<string, mixed>
     */
    private function getInspectorDashboardData(int $userId, bool $isAdmin): array
    {
        $profileModel  = new ProfileModel();
        $resourceModel = new ResourceModel();
        $commentModel  = new CommentModel();
        $moduleModel   = new TrainingModuleModel();

        $disciplines = $profileModel->getDisciplinesByUserId($userId);

        return [
            'disciplines'            => $disciplines,
            'level_options'          => self::LEVEL_OPTIONS,
            'my_disciplinary_count'  => $resourceModel->countByUploader($userId, 'disciplinary'),
            'my_disciplinary'        => $resourceModel->getByUploader($userId, 'disciplinary', 10),
            'my_modules_count'       => $moduleModel->countByCreator($userId),
            'my_modules'             => $moduleModel->getByCreator($userId, 10),
            'pending_comments_count' => $commentModel->countPendingDisciplinaryForInspector($disciplines, $isAdmin),
            'pending_comments'       => $commentModel->getPendingDisciplinaryForInspector($disciplines, $isAdmin, 12),
            'regional_resources'     => $resourceModel->countPublishedDisciplinaryByDisciplines($disciplines, $isAdmin),
            'regional_downloads'     => $resourceModel->sumPublishedDisciplinaryDownloadsByDisciplines($disciplines, $isAdmin),
        ];
    }

    /**
     * Build service personnel dashboard data.
     *
     * @return array<string, mixed>
     */
    private function getServicePersonnelDashboardData(int $userId): array
    {
        $resourceModel = new ResourceModel();
        $audienceModel = new AudienceRequestModel();
        $dossierModel  = new DossierTrackingModel();

        return [
            'my_admin_docs_count'      => $resourceModel->countByUploader($userId, 'administrative'),
            'regional_admin_docs_count'=> $resourceModel->countByType('administrative', true),
            'pending_audiences_count'  => $audienceModel->countByStatuses(['nouvelle']),
            'active_dossiers_count'    => $dossierModel->countByStatuses(['recu', 'en_traitement']),
            'my_admin_docs'            => $resourceModel->getByUploader($userId, 'administrative', 10),
            'recent_audiences'         => $audienceModel->getRecent(8),
            'recent_dossiers'          => $dossierModel->getRecent(8),
        ];
    }

    /**
     * Build admin workspace dashboard data.
     *
     * @return array<string, mixed>
     */
    private function getAdminWorkspaceData(int $userId): array
    {
        $userModel      = new UserModel();
        $resourceModel  = new ResourceModel();
        $estModel       = new EstablishmentModel();
        $audienceModel  = new AudienceRequestModel();
        $dossierModel   = new DossierTrackingModel();
        $ideaModel      = new IdeaModel();

        return [
            'total_users'             => $userModel->countAll(),
            'pending_user_count'      => $userModel->countPendingValidation(),
            'total_resources'         => $resourceModel->countAllResults(),
            'total_establishments'    => $estModel->countAllResults(),
            'total_admin_resources'   => $resourceModel->countByType('administrative', true),
            'total_disciplinary'      => $resourceModel->countByType('disciplinary', true),
            'pending_audiences_count' => $audienceModel->countByStatuses(['nouvelle']),
            'active_dossiers_count'   => $dossierModel->countByStatuses(['recu', 'en_traitement']),
            'ideas_pending_count'     => $ideaModel->countByStatus('nouvelle'),
            'role_distribution'       => $userModel->getRoleDistribution(),
            'recent_admin_docs'       => $resourceModel->getLatestByType('administrative', 8),
            'recent_disciplinary'     => $resourceModel->getLatestByType('disciplinary', 8),
            'admin_display_name'      => $this->getDisplayName($userId),
        ];
    }

    /**
     * Ensure current session role is inspector or admin.
     */
    private function assertInspectorRole(): bool
    {
        $role = (string) (session()->get('role') ?? '');
        if (! in_array($role, ['inspecteur', 'admin'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $role === 'admin';
    }

    /**
     * Ensure current session role is service personnel or admin.
     */
    private function assertServicePersonnelRole(): bool
    {
        $role = (string) (session()->get('role') ?? '');
        if (! in_array($role, ['service_personnel', 'admin'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $role === 'admin';
    }

    /**
     * Resolve display name from profile fallback.
     */
    private function getDisplayName(int $userId): string
    {
        $profile = (new ProfileModel())->where('user_id', $userId)->first();
        if (is_array($profile)) {
            $fullName = trim((string) ($profile['prenom'] ?? '') . ' ' . (string) ($profile['nom'] ?? ''));
            if ($fullName !== '') {
                return $fullName;
            }
        }

        return (string) (session()->get('email') ?? ('Utilisateur #' . $userId));
    }

    /**
     * Build six-month download series for chart rendering.
     *
     * @return array{labels: list<string>, data: list<int>}
     */
    private function buildMonthlyDownloadSeries(ResourceDownloadModel $downloadModel, int $userId): array
    {
        $monthLabelsFr = [
            1 => 'Jan',
            2 => 'Fev',
            3 => 'Mar',
            4 => 'Avr',
            5 => 'Mai',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aou',
            9 => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec',
        ];
        $monthLabelsEn = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'May',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aug',
            9 => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec',
        ];

        $now       = new \DateTimeImmutable('first day of this month');
        $startDate = $now->modify('-5 months')->setTime(0, 0);
        $rawRows   = $downloadModel->getMonthlyCountsByUserSince($userId, $startDate->format('Y-m-d H:i:s'));
        $totals    = [];
        foreach ($rawRows as $row) {
            $monthKey = (string) ($row['month_key'] ?? '');
            if ($monthKey === '') {
                continue;
            }
            $totals[$monthKey] = (int) ($row['total'] ?? 0);
        }

        $locale = service('request')->getLocale();
        $labels = [];
        $data   = [];
        for ($i = 0; $i < 6; $i++) {
            $month = $startDate->modify('+' . $i . ' months');
            $key   = $month->format('Y-m');
            $num   = (int) $month->format('n');
            $labels[] = $locale === 'en' ? ($monthLabelsEn[$num] ?? $month->format('M')) : ($monthLabelsFr[$num] ?? $month->format('M'));
            $data[]   = $totals[$key] ?? 0;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Validate and move uploaded files according to mime policy.
     *
     * @param array<string, list<string>> $allowedMimesByExtension
     *
     * @return array{files: list<array{name:string,path:string}>, error: string|null}
     */
    private function collectUploadedResourceFiles(array $allowedMimesByExtension, string $errorPrefix): array
    {
        $uploadedFiles = $this->request->getFileMultiple('files');
        if (! is_array($uploadedFiles) || $uploadedFiles === []) {
            return ['files' => [], 'error' => lang($errorPrefix . '.files_required')];
        }

        $validFiles = [];
        foreach ($uploadedFiles as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }
            if ($file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (! $file->isValid()) {
                return ['files' => [], 'error' => lang($errorPrefix . '.invalid_file')];
            }
            if ($file->getSize() > self::MAX_UPLOAD_SIZE) {
                return ['files' => [], 'error' => lang($errorPrefix . '.file_too_large')];
            }

            $extension = strtolower((string) $file->getClientExtension());
            if (! array_key_exists($extension, $allowedMimesByExtension)) {
                return ['files' => [], 'error' => lang($errorPrefix . '.invalid_extension')];
            }

            $mime = strtolower((string) $file->getMimeType());
            if (! $this->isAllowedResourceMime($extension, $mime, $allowedMimesByExtension)) {
                return ['files' => [], 'error' => lang($errorPrefix . '.invalid_mime')];
            }

            $validFiles[] = $file;
        }

        if ($validFiles === []) {
            return ['files' => [], 'error' => lang($errorPrefix . '.files_required')];
        }

        $stored = [];
        foreach ($validFiles as $file) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);
            $stored[] = [
                'name' => $file->getClientName(),
                'path' => $newName,
            ];
        }

        return ['files' => $stored, 'error' => null];
    }

    /**
     * Check mime against extension whitelist.
     *
     * @param array<string, list<string>> $allowedMimesByExtension
     */
    private function isAllowedResourceMime(string $extension, string $mime, array $allowedMimesByExtension): bool
    {
        $allowed = $allowedMimesByExtension[$extension] ?? [];

        return in_array($mime, $allowed, true);
    }

    /**
     * Normalize quiz JSON payload for module creation.
     *
     * @return array{quiz: list<array{question:string,options:list<string>,correct_index:int}>, error:string|null}
     */
    private function normalizeQuizPayload(string $quizInput): array
    {
        $decoded = json_decode($quizInput, true);
        if (! is_array($decoded)) {
            return ['quiz' => [], 'error' => lang('App.Dashboard.Inspector.errors.quiz_json')];
        }

        if (count($decoded) < 5 || count($decoded) > 10) {
            return ['quiz' => [], 'error' => lang('App.Dashboard.Inspector.errors.quiz_count')];
        }

        $normalized = [];
        foreach ($decoded as $index => $questionData) {
            if (! is_array($questionData)) {
                return ['quiz' => [], 'error' => lang('App.Dashboard.Inspector.errors.quiz_structure')];
            }

            $questionText = trim((string) ($questionData['question'] ?? ''));
            $optionsRaw   = $questionData['options'] ?? [];
            if ($questionText === '' || ! is_array($optionsRaw)) {
                return ['quiz' => [], 'error' => lang('App.Dashboard.Inspector.errors.quiz_structure')];
            }

            $options = [];
            foreach ($optionsRaw as $option) {
                $clean = trim((string) $option);
                if ($clean !== '') {
                    $options[] = $clean;
                }
            }
            if (count($options) < 2) {
                return ['quiz' => [], 'error' => lang('App.Dashboard.Inspector.errors.quiz_options')];
            }

            $correct = $questionData['correct_index'] ?? $questionData['correct'] ?? null;
            if (is_numeric($correct)) {
                $correctIndex = (int) $correct;
            } elseif (is_string($correct)) {
                $found = array_search(trim($correct), $options, true);
                $correctIndex = $found === false ? -1 : (int) $found;
            } else {
                $correctIndex = -1;
            }

            if ($correctIndex < 0 || $correctIndex >= count($options)) {
                return ['quiz' => [], 'error' => lang('App.Dashboard.Inspector.errors.quiz_correct') . ' #' . ($index + 1) . '.'];
            }

            $normalized[] = [
                'question'      => $questionText,
                'options'       => $options,
                'correct_index' => $correctIndex,
            ];
        }

        return ['quiz' => $normalized, 'error' => null];
    }
}
