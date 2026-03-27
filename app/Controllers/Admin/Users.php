<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Admin: user list, role assignment, activation, and profile review status.
 */
class Users extends BaseController
{
    public function index()
    {
        $model = new UserModel();

        return view('admin/users/index', [
            'users' => $model->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function edit(int $id)
    {
        $model = new UserModel();
        $user = $model->find($id);
        if (! is_array($user)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($this->request->getMethod() === 'post') {
            $model->update($id, [
                'role' => (string) $this->request->getPost('role'),
                'is_active' => (int) $this->request->getPost('is_active'),
                'profile_review_status' => (string) ($this->request->getPost('profile_review_status') ?: 'draft'),
            ]);

            return redirect()->to('/admin/users')->with('success', 'Utilisateur mis a jour.');
        }

        return view('admin/users/edit', ['user' => $user]);
    }
}
