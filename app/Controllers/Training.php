<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\TrainingEnrollmentModel;
use App\Models\TrainingModuleModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Training modules: list, show, enroll, progress, quiz, certificate.
 */
class Training extends BaseController
{
    public function index()
    {
        $model  = new TrainingModuleModel();
        $enroll = new TrainingEnrollmentModel();
        $userId = session()->get('user_id');
        $modules = $model->orderBy('created_at', 'DESC')->findAll();
        foreach ($modules as &$m) {
            $e = $userId ? $enroll->where('module_id', $m['id'])->where('user_id', $userId)->first() : null;
            $m['enrolled'] = (bool) $e;
            $m['progress'] = $e['progress_percentage'] ?? 0;
            $m['quiz_score'] = $e['quiz_score'] ?? null;
            $m['certificate_issued'] = ! empty($e['certificate_issued']);
        }
        return view('training/index', ['modules' => $modules]);
    }

    /**
     * Show module detail and enroll button.
     */
    public function show(int $id)
    {
        $model  = new TrainingModuleModel();
        $module = $model->find($id);
        if (! $module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $enroll = new TrainingEnrollmentModel();
        $userId = session()->get('user_id');
        $enrollment = $userId ? $enroll->where('module_id', $id)->where('user_id', $userId)->first() : null;
        return view('training/show', ['module' => $module, 'enrollment' => $enrollment]);
    }

    /**
     * Enroll user in module (start).
     */
    public function start(int $id)
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }
        $model  = new TrainingModuleModel();
        $module = $model->find($id);
        if (! $module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $enroll = new TrainingEnrollmentModel();
        $existing = $enroll->where('module_id', $id)->where('user_id', $userId)->first();
        if (! $existing) {
            $enroll->insert(['module_id' => $id, 'user_id' => $userId, 'progress_percentage' => 0]);
        }
        return redirect()->to(base_url('training/progress/' . $id));
    }

    /**
     * Read content and update progress.
     */
    public function progress(int $id)
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }
        $model  = new TrainingModuleModel();
        $enroll = new TrainingEnrollmentModel();
        $module = $model->find($id);
        if (! $module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $enrollment = $enroll->where('module_id', $id)->where('user_id', $userId)->first();
        if (! $enrollment) {
            return redirect()->to(base_url('training/show/' . $id));
        }
        if ($this->request->getMethod() === 'post' && $this->request->getPost('progress')) {
            $pct = (int) $this->request->getPost('progress');
            $pct = max(0, min(100, $pct));
            $enroll->update($enrollment['id'], ['progress_percentage' => $pct]);
            $enrollment['progress_percentage'] = $pct;
        }
        return view('training/progress', ['module' => $module, 'enrollment' => $enrollment]);
    }

    /**
     * Quiz page.
     */
    public function quiz(int $id)
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }
        $model  = new TrainingModuleModel();
        $enroll = new TrainingEnrollmentModel();
        $module = $model->find($id);
        if (! $module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $enrollment = $enroll->where('module_id', $id)->where('user_id', $userId)->first();
        if (! $enrollment) {
            return redirect()->to(base_url('training/show/' . $id));
        }
        $quiz = json_decode($module['quiz'] ?? '[]', true);
        if (! is_array($quiz) || empty($quiz)) {
            return redirect()->back()->with('error', 'Ce module n\'a pas de quiz.');
        }
        return view('training/quiz', ['module' => $module, 'enrollment' => $enrollment, 'quiz' => $quiz]);
    }

    /**
     * Submit quiz answers; if score >= 80%, set certificate_issued and completed_at.
     */
    public function submitQuiz(int $id)
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }
        $model  = new TrainingModuleModel();
        $enroll = new TrainingEnrollmentModel();
        $module = $model->find($id);
        if (! $module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $enrollment = $enroll->where('module_id', $id)->where('user_id', $userId)->first();
        if (! $enrollment) {
            return redirect()->to(base_url('training/show/' . $id));
        }
        $quiz = json_decode($module['quiz'] ?? '[]', true);
        if (! is_array($quiz) || empty($quiz)) {
            return redirect()->back();
        }
        $correct = 0;
        foreach ($quiz as $i => $q) {
            $key = 'q' . $i;
            $answer = $this->request->getPost($key);
            $right = $q['correct'] ?? $q['correct_index'] ?? null;
            if (isset($q['options']) && is_array($q['options'])) {
                if ((string) $answer === (string) $right || (isset($q['options'][$right]) && (string) $answer === (string) $q['options'][$right])) {
                    $correct++;
                }
            } else {
                if ((string) $answer === (string) $right) {
                    $correct++;
                }
            }
        }
        $score = count($quiz) > 0 ? (int) round($correct / count($quiz) * 100) : 0;
        $enroll->update($enrollment['id'], [
            'quiz_score'          => $score,
            'progress_percentage' => 100,
            'certificate_issued'  => $score >= 80 ? 1 : 0,
            'completed_at'        => $score >= 80 ? date('Y-m-d H:i:s') : null,
        ]);
        if ($score >= 80) {
            return redirect()->to(base_url('training/certificate/' . $id))->with('success', 'Félicitations ! Vous avez réussi le quiz. Téléchargez votre certificat.');
        }
        return redirect()->back()->with('error', 'Score : ' . $score . ' %. Il faut 80 % minimum pour obtenir le certificat.');
    }

    /**
     * Download certificate (HTML for print/save as PDF).
     */
    public function certificate(int $id): ResponseInterface|string
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }
        $enroll  = new TrainingEnrollmentModel();
        $model   = new TrainingModuleModel();
        $userMod = new UserModel();
        $module = $model->find($id);
        if (! $module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $enrollment = $enroll->where('module_id', $id)->where('user_id', $userId)->first();
        if (! $enrollment || empty($enrollment['certificate_issued']) || (int) ($enrollment['quiz_score'] ?? 0) < 80) {
            return redirect()->to(base_url('training/show/' . $id))->with('error', 'Certificat non disponible.');
        }
        $user = $userMod->find($userId);
        $profile = (new \App\Models\ProfileModel())->where('user_id', $userId)->first();
        $name = ($profile['prenom'] ?? '') . ' ' . ($profile['nom'] ?? $user['email'] ?? 'Participant');
        $html = view('training/certificate', [
            'module' => $module,
            'name'   => $name,
            'date'   => $enrollment['completed_at'] ?? date('d/m/Y'),
            'score'  => $enrollment['quiz_score'] ?? 0,
        ]);
        return $this->response
            ->setHeader('Content-Type', 'text/html; charset=UTF-8')
            ->setHeader('Content-Disposition', 'inline; filename="certificat-' . $id . '.html"')
            ->setBody($html);
    }
}
