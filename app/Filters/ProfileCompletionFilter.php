<?php

declare(strict_types=1);

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ProfileCompletionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return null;
        }

        $path = trim($request->getUri()->getPath(), '/');
        if ($path === 'logout' || str_ends_with($path, 'dashboard/profile')) {
            return null;
        }

        $user = (new UserModel())->find($userId);
        if (! is_array($user)) {
            return null;
        }

        if ((int) ($user['profile_is_complete'] ?? 0) === 1) {
            return null;
        }

        return redirect()->to('/dashboard/profile')->with('error', lang('App.Profile.completion_locked_message'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
