<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\TrainingModuleModel;

/**
 * Admin: CRUD training modules and quiz.
 */
class Training extends BaseController
{
    public function index()
    {
        $model   = new TrainingModuleModel();
        $modules = $model->orderBy('created_at', 'DESC')->findAll();
        return view('admin/training/index', ['modules' => $modules]);
    }

    /**
     * Create module (form + save).
     */
    public function create()
    {
        if ($this->request->getMethod() !== 'post') {
            return view('admin/training/form', ['module' => null]);
        }
        $model = new TrainingModuleModel();
        $quiz  = $this->request->getPost('quiz');
        $quizDecoded = is_string($quiz) ? json_decode($quiz, true) : $quiz;
        $data = [
            'title'            => $this->request->getPost('title'),
            'description'     => $this->request->getPost('description'),
            'objectives'      => $this->request->getPost('objectives'),
            'content'         => $this->request->getPost('content'),
            'quiz'            => is_array($quizDecoded) ? json_encode($quizDecoded) : '[]',
            'created_by'      => session()->get('user_id'),
            'duration_minutes'=> $this->request->getPost('duration_minutes') ?: null,
        ];
        $model->insert($data);
        return redirect()->to('/admin/training-modules')->with('success', 'Module crÃ©Ã©.');
    }

    /**
     * Edit module.
     */
    public function edit(int $id)
    {
        $model  = new TrainingModuleModel();
        $module = $model->find($id);
        if (! $module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if ($this->request->getMethod() === 'post') {
            $quiz = $this->request->getPost('quiz');
            $quizDecoded = is_string($quiz) ? json_decode($quiz, true) : $quiz;
            $model->update($id, [
                'title'            => $this->request->getPost('title'),
                'description'     => $this->request->getPost('description'),
                'objectives'      => $this->request->getPost('objectives'),
                'content'         => $this->request->getPost('content'),
                'quiz'            => is_array($quizDecoded) ? json_encode($quizDecoded) : $module['quiz'],
                'duration_minutes'=> $this->request->getPost('duration_minutes') ?: null,
            ]);
            return redirect()->to('/admin/training-modules')->with('success', 'Module mis Ã  jour.');
        }
        return view('admin/training/form', ['module' => $module]);
    }

    public function delete(int $id)
    {
        $model = new TrainingModuleModel();
        if ($model->find($id)) {
            $model->delete($id);
        }
        return redirect()->back()->with('success', 'Module supprimÃ©.');
    }
}





