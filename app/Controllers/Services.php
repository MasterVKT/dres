<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\AudienceRequestModel;
use App\Models\DossierTrackingModel;
use App\Models\FileDepositModel;
use App\Models\SettingModel;

/**
 * Public and dashboard services: audience request, file tracking, file deposit.
 */
class Services extends BaseController
{
    public function audience()
    {
        $settingModel = new SettingModel();
        $slots = $settingModel->getValue('audience_slots') ?: 'Créneaux à définir par l\'administration.';
        return view('services/audience', ['audience_slots' => $slots]);
    }

    public function saveAudience()
    {
        $rules = [
            'nom'   => 'required|min_length[2]|max_length[100]',
            'telephone' => 'required|max_length[20]',
            'motif' => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $model = new AudienceRequestModel();
        $data = [
            'nom'            => $this->request->getPost('nom'),
            'telephone'      => $this->request->getPost('telephone'),
            'whatsapp'       => $this->request->getPost('whatsapp') ?: null,
            'motif'          => $this->request->getPost('motif'),
            'date_souhaitee' => $this->request->getPost('date_souhaitee') ?: null,
        ];
        $model->insert($data);
        return redirect()->back()->with('success', 'Demande d\'audience envoyée. Vous serez contacté pour confirmation.');
    }

    public function trackFileForm()
    {
        return view('services/track_file');
    }

    public function trackFile()
    {
        $ref = $this->request->getPost('reference');
        if (! $ref) {
            return redirect()->back()->with('error', 'Veuillez saisir une référence.');
        }
        $model   = new DossierTrackingModel();
        $dossier = $model->where('reference', $ref)->first();
        return view('services/track_result', ['dossier' => $dossier]);
    }

    public function fileDepositForm()
    {
        return view('services/file_deposit');
    }

    public function saveFileDeposit()
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }
        $rules = ['service_cible' => 'required|max_length[100]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Service cible requis.');
        }
        $allowed = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'xlsx'];
        $files   = [];
        $uploaded = $this->request->getFileMultiple('files');
        if (! empty($uploaded)) {
            foreach ($uploaded as $file) {
                if ($file->isValid() && $file->getSize() <= 50 * 1024 * 1024) {
                    $ext = strtolower($file->getClientExtension());
                    if (in_array($ext, $allowed, true)) {
                        $name = $file->getRandomName();
                        $file->move(WRITEPATH . 'uploads', $name);
                        $files[] = ['name' => $file->getClientName(), 'path' => $name];
                    }
                }
            }
        }
        $model = new FileDepositModel();
        $model->insert([
            'user_id'       => $userId,
            'service_cible' => $this->request->getPost('service_cible'),
            'files'         => json_encode($files),
            'message'       => $this->request->getPost('message') ?: null,
        ]);
        return redirect()->back()->with('success', 'Dépôt enregistré. Vous recevrez un accusé de réception.');
    }
}
