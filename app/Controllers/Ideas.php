<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\IdeaModel;

/**
 * Ideas box: list, submit (anonymous optional), like.
 */
class Ideas extends BaseController
{
    public function index()
    {
        $model = new IdeaModel();
        $ideas = $model->whereIn('status', ['publiee', 'nouvelle', 'etudiee'])->orderBy('created_at', 'DESC')->findAll();
        return view('ideas/index', ['ideas' => $ideas]);
    }

    public function submit()
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }
        $rules = ['title' => 'required|min_length[3]', 'content' => 'required'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $model = new IdeaModel();
        $model->insert([
            'title'        => $this->request->getPost('title'),
            'content'      => $this->request->getPost('content'),
            'user_id'      => $this->request->getPost('is_anonymous') ? null : $userId,
            'is_anonymous' => $this->request->getPost('is_anonymous') ? 1 : 0,
        ]);
        return redirect()->back()->with('success', 'Idée soumise. Elle sera modérée avant publication.');
    }

    public function like(int $id)
    {
        if (! session()->has('user_id')) {
            return redirect()->to('/login');
        }
        $model = new IdeaModel();
        $idea = $model->find($id);
        if ($idea) {
            $model->update($id, ['likes' => (int) ($idea['likes'] ?? 0) + 1]);
        }
        return redirect()->back();
    }
}
