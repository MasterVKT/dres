<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CommentModel;
use App\Models\ResourceDownloadModel;
use App\Models\ResourceModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Public resources: hub, pedagogical list, administrative list, detail, and download.
 */
class Resources extends BaseController
{
    /**
     * Public resources hub page.
     */
    public function index()
    {
        $model = new ResourceModel();

        return view('resources/hub', [
            'pedagogical_count'   => $model->countByType('disciplinary', true),
            'administrative_count'=> $model->countByType('administrative', true),
            'latest_pedagogical'  => $model->getLatestPublished(3, 'disciplinary'),
            'latest_administrative' => $model->getLatestPublished(3, 'administrative'),
        ]);
    }

    /**
     * Public pedagogical resources list.
     */
    public function pedagogiques()
    {
        $model = new ResourceModel();
        $disciplinary = $model->getPublished('disciplinary');

        return view('resources/pedagogical', [
            'disciplinary'               => $disciplinary,
            'disciplinary_by_discipline' => $this->groupByDiscipline($disciplinary),
        ]);
    }

    /**
     * Public administrative resources list.
     */
    public function administratives()
    {
        $model = new ResourceModel();
        $administrative = $model->getPublished('administrative');

        return view('resources/administrative', [
            'administrative' => $administrative,
        ]);
    }

    /**
     * Resource detail page.
     */
    public function detail($id)
    {
        $model = new ResourceModel();
        $commentModel = new CommentModel();
        $resource = $model->find((int) $id);

        if (! $resource || ! $resource['is_published']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $isDisciplinary = (string) ($resource['type'] ?? '') === 'disciplinary';
        $model->update((int) $id, ['views' => (int) ($resource['views'] ?? 0) + 1]);

        if ($isDisciplinary && $this->request->getMethod() === 'post' && session()->has('user_id')) {
            $rules = ['content' => 'required|min_length[3]'];
            if ($this->validate($rules)) {
                $commentModel->insert([
                    'resource_id'  => $id,
                    'user_id'      => session()->get('user_id'),
                    'content'      => $this->request->getPost('content'),
                    'is_moderated' => 0,
                ]);

                return redirect()->to(current_url())->with('success', lang('App.Resources.comments_pending'));
            }
        }

        return view('resources/detail', [
            'resource'         => $resource,
            'is_disciplinary'  => $isDisciplinary,
            'comments'         => $isDisciplinary
                ? $commentModel->where('resource_id', $id)->where('is_moderated', 1)->findAll()
                : [],
        ]);
    }

    /**
     * Secure file download for a resource (by resource id and file index).
     */
    public function download(int $id, int $fileIndex): ResponseInterface
    {
        $model = new ResourceModel();
        $resource = $model->find($id);
        if (! $resource || ! $resource['is_published']) {
            return $this->response->setStatusCode(404);
        }

        $files = json_decode($resource['files'] ?? '[]', true);
        if (! is_array($files) || ! isset($files[$fileIndex])) {
            return $this->response->setStatusCode(404);
        }

        $file = $files[$fileIndex];
        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . ($file['path'] ?? $file['name'] ?? '');
        if (! is_file($path)) {
            return $this->response->setStatusCode(404);
        }

        $model->update($id, ['downloads' => (int) ($resource['downloads'] ?? 0) + 1]);

        try {
            $downloadLogModel = new ResourceDownloadModel();
            $downloadLogModel->insert([
                'resource_id'   => $id,
                'user_id'       => session()->get('user_id') ? (int) session()->get('user_id') : null,
                'ip_address'    => (string) $this->request->getIPAddress(),
                'user_agent'    => mb_substr((string) ($this->request->getUserAgent()?->getAgentString() ?? ''), 0, 255),
                'downloaded_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $exception) {
            log_message('warning', 'Download log insert skipped: {message}', ['message' => $exception->getMessage()]);
        }

        $name = $file['name'] ?? 'download';
        return $this->response
            ->setHeader('Content-Type', 'application/octet-stream')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $name . '"')
            ->setBody(file_get_contents($path));
    }

    /**
     * User's resources (dashboard).
     */
    public function my()
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }

        $model = new ResourceModel();
        return view('dashboard/resources_my', [
            'resources' => $model->getByUploader((int) $userId, null, 50),
        ]);
    }

    /**
     * Group pedagogical resources by discipline label.
     *
     * @param array<int, array<string, mixed>> $resources
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function groupByDiscipline(array $resources): array
    {
        $grouped = [];
        foreach ($resources as $resource) {
            $discipline = trim((string) ($resource['discipline'] ?? ''));
            $key = $discipline !== '' ? $discipline : lang('App.Resources.uncategorized');
            if (! isset($grouped[$key])) {
                $grouped[$key] = [];
            }
            $grouped[$key][] = $resource;
        }

        ksort($grouped);
        return $grouped;
    }
}
