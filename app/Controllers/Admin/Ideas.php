<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\IdeaModel;

/**
 * Admin: moderate ideas (status: nouvelle, etudiee, publiee, rejetee).
 */
class Ideas extends BaseController
{
    public function index()
    {
        $model = new IdeaModel();
        $data['ideas'] = $model->orderBy('created_at', 'DESC')->findAll();
        return view('admin/ideas/index', $data);
    }

    public function updateStatus(int $id)
    {
        $model = new IdeaModel();
        $idea  = $model->find($id);
        if (! $idea) {
            return redirect()->back();
        }
        $status = $this->request->getPost('status');
        if (in_array($status, ['nouvelle', 'etudiee', 'publiee', 'rejetee'], true)) {
            $model->update($id, ['status' => $status]);
        }
        return redirect()->back()->with('success', 'Statut mis Ã  jour.');
    }
}





