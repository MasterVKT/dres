<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AudienceRequestModel;
use App\Models\DossierTrackingModel;
use App\Models\EstablishmentModel;
use App\Models\IdeaModel;
use App\Models\ResourceModel;
use App\Models\UserModel;

/**
 * Back-office dashboard for admin and service personnel.
 */
class Dashboard extends BaseController
{
    /**
     * Display role-aware back-office overview.
     */
    public function index()
    {
        $role          = (string) (session()->get('role') ?? '');
        $isAdmin       = $role === 'admin';
        $userId        = (int) (session()->get('user_id') ?? 0);
        $resourceModel = new ResourceModel();
        $audienceModel = new AudienceRequestModel();
        $dossierModel  = new DossierTrackingModel();

        $data = [
            'is_admin'                  => $isAdmin,
            'total_resources'           => $resourceModel->countAllResults(),
            'administrative_resources'  => $resourceModel->countByType('administrative', true),
            'disciplinary_resources'    => $resourceModel->countByType('disciplinary', true),
            'pending_audiences'         => $audienceModel->countByStatuses(['nouvelle']),
            'active_dossiers'           => $dossierModel->countByStatuses(['recu', 'en_traitement']),
            'recent_admin_resources'    => $resourceModel->getLatestByType('administrative', 8),
            'recent_audiences'          => $audienceModel->getRecent(6),
            'recent_dossiers'           => $dossierModel->getRecent(6),
        ];

        if ($isAdmin) {
            $userModel = new UserModel();
            $ideaModel = new IdeaModel();
            $estModel  = new EstablishmentModel();
            $data = array_merge($data, [
                'total_users'          => $userModel->countAll(),
                'pending_users'        => $userModel->countPendingValidation(),
                'total_establishments' => $estModel->countAllResults(),
                'ideas_pending'        => $ideaModel->countByStatus('nouvelle'),
                'role_distribution'    => $userModel->getRoleDistribution(),
            ]);
        } else {
            $data = array_merge($data, [
                'my_admin_resources' => $resourceModel->countByUploader($userId, 'administrative'),
            ]);
        }

        return view('admin/dashboard', $data);
    }
}
