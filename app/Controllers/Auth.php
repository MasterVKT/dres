<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Authentication: login, register, logout.
 */
class Auth extends BaseController
{
    public function login()
    {
        if (session()->has('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    /**
     * Process login form.
     */
    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', lang('App.Auth.login') . ' : ' . implode(' ', $this->validator->getErrors()));
        }
        $userModel = new UserModel();
        $user      = $userModel->where('email', $this->request->getPost('email'))->first();
        if ($user && password_verify((string) $this->request->getPost('password'), $user['password']) && ! empty($user['is_active'])) {
            session()->set([
                'user_id' => $user['id'],
                'role'    => $user['role'],
                'email'   => $user['email'],
                'profile_is_complete' => (int) ($user['profile_is_complete'] ?? 0),
                'profile_completion_percentage' => (int) ($user['profile_completion_percentage'] ?? 0),
                'profile_review_status' => (string) ($user['profile_review_status'] ?? 'draft'),
            ]);
            if ((int) ($user['profile_is_complete'] ?? 0) !== 1) {
                return redirect()->to('/dashboard/profile')->with('error', lang('App.Profile.completion_locked_message'));
            }

            return redirect()->to('/dashboard');
        }
        return redirect()->back()->with('error', 'Identifiants incorrects ou compte en attente de validation.');
    }

    public function register()
    {
        return view('auth/register');
    }

    /**
     * Process registration; new users are inactive until admin validation.
     */
    public function attemptRegister()
    {
        $rules = [
            'matricule'        => 'required|min_length[2]|max_length[50]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $userModel = new UserModel();
        $data      = [
            'matricule' => $this->request->getPost('matricule'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash((string) $this->request->getPost('password'), PASSWORD_ARGON2ID),
            'role'      => 'personnel',
            'is_active' => 0,
            'profile_completion_percentage' => 0,
            'profile_is_complete' => 0,
            'profile_review_status' => 'draft',
        ];
        if ($userModel->insert($data)) {
            return redirect()->to('/login')->with('success', lang('App.Auth.wait_valid'));
        }
        return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'inscription.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
