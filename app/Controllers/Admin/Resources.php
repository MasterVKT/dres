<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ResourceModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;

class Resources extends BaseController
{
    private const MAX_FILE_SIZE = 50 * 1024 * 1024;

    private const MIME_BY_EXTENSION = [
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
        'gif'  => ['image/gif'],
        'mp4'  => ['video/mp4', 'application/mp4'],
        'mp3'  => ['audio/mpeg', 'audio/mp3'],
        'zip'  => ['application/zip', 'application/x-zip-compressed', 'multipart/x-zip', 'application/octet-stream'],
    ];

    /**
     * Show resources list according to connected role.
     */
    public function index()
    {
        $model = new ResourceModel();
        $role  = (string) (session()->get('role') ?? '');

        if ($role === 'service_personnel') {
            $resources = $model->getAdminList('administrative', null, 200);
        } else {
            $resources = $model->getAdminList(null, null, 300);
        }

        return view('admin/resources/list', [
            'resources' => $resources,
            'is_admin'  => $role === 'admin',
            'role'      => $role,
        ]);
    }

    /**
     * Display upload form with role-based allowed types.
     */
    public function uploadForm()
    {
        $role = (string) (session()->get('role') ?? '');
        if ($role !== 'admin' && $role !== 'service_personnel') {
            throw PageNotFoundException::forPageNotFound();
        }

        $allowedTypes = $role === 'service_personnel'
            ? ['administrative']
            : ['disciplinary', 'administrative', 'training_module'];

        return view('admin/resources/upload', [
            'allowed_types' => $allowedTypes,
            'role'          => $role,
        ]);
    }

    /**
     * Upload resource with strict file validation and role restrictions.
     */
    public function upload()
    {
        $role = (string) (session()->get('role') ?? '');
        if ($role !== 'admin' && $role !== 'service_personnel') {
            throw PageNotFoundException::forPageNotFound();
        }

        $allowedTypes = $role === 'service_personnel'
            ? ['administrative']
            : ['disciplinary', 'administrative', 'training_module'];

        $type = (string) $this->request->getPost('type');
        if (! in_array($type, $allowedTypes, true)) {
            return redirect()->back()->withInput()->with('error', 'Type de ressource non autorise pour ce role.');
        }

        $rules = [
            'title'       => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[2000]',
            'discipline'  => 'permit_empty|max_length[100]',
            'niveau'      => 'permit_empty|max_length[50]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $filesResult = $this->collectFiles();
        if ($filesResult['error'] !== null) {
            return redirect()->back()->withInput()->with('error', $filesResult['error']);
        }

        $discipline = $type === 'disciplinary' ? $this->request->getPost('discipline') : null;

        $model = new ResourceModel();
        $model->insert([
            'type'         => $type,
            'title'        => (string) $this->request->getPost('title'),
            'description'  => $this->request->getPost('description') ?: null,
            'discipline'   => $discipline ?: null,
            'niveau'       => $this->request->getPost('niveau') ?: null,
            'files'        => json_encode($filesResult['files'], JSON_UNESCAPED_UNICODE),
            'uploaded_by'  => (int) (session()->get('user_id') ?? 0),
            'is_published' => 1,
        ]);

        return redirect()->to('/admin/resources')->with('success', 'Ressource publiee.');
    }

    /**
     * Validate uploaded files against extension/mime policy.
     *
     * @return array{files:list<array{name:string,path:string}>,error:string|null}
     */
    private function collectFiles(): array
    {
        $uploadedFiles = $this->request->getFileMultiple('files');
        if (! is_array($uploadedFiles) || $uploadedFiles === []) {
            return ['files' => [], 'error' => 'Veuillez joindre au moins un fichier valide.'];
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
                return ['files' => [], 'error' => 'Un fichier est invalide.'];
            }
            if ($file->getSize() > self::MAX_FILE_SIZE) {
                return ['files' => [], 'error' => 'Un fichier depasse 50 Mo.'];
            }

            $extension = strtolower((string) $file->getClientExtension());
            if (! array_key_exists($extension, self::MIME_BY_EXTENSION)) {
                return ['files' => [], 'error' => 'Extension de fichier non autorisee.'];
            }

            $mime = strtolower((string) $file->getMimeType());
            if (! in_array($mime, self::MIME_BY_EXTENSION[$extension], true)) {
                return ['files' => [], 'error' => 'Type MIME de fichier non autorise.'];
            }

            $validFiles[] = $file;
        }

        if ($validFiles === []) {
            return ['files' => [], 'error' => 'Veuillez joindre au moins un fichier valide.'];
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
}
