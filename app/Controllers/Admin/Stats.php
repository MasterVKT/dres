<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AudienceRequestModel;
use App\Models\DossierTrackingModel;
use App\Models\EstablishmentModel;
use App\Models\ResourceModel;
use App\Models\UserModel;

/**
 * Back-office statistics (admin full, service personnel limited scope).
 */
class Stats extends BaseController
{
    /**
     * Display statistics page according to connected role.
     */
    public function index()
    {
        $role          = (string) (session()->get('role') ?? '');
        $isAdmin       = $role === 'admin';
        $userModel     = new UserModel();
        $resourceModel = new ResourceModel();
        $estModel      = new EstablishmentModel();
        $audienceModel = new AudienceRequestModel();
        $dossierModel  = new DossierTrackingModel();

        $data = [
            'is_admin'                 => $isAdmin,
            'total_resources'          => $resourceModel->countAllResults(),
            'administrative_resources' => $resourceModel->countByType('administrative', true),
            'disciplinary_resources'   => $resourceModel->countByType('disciplinary', true),
            'pending_audiences'        => $audienceModel->countByStatuses(['nouvelle']),
            'active_dossiers'          => $dossierModel->countByStatuses(['recu', 'en_traitement']),
            'total_establishments'     => $estModel->countAllResults(),
        ];

        if ($isAdmin) {
            $data = array_merge($data, [
                'total_users'       => $userModel->countAll(),
                'pending_users'     => $userModel->countPendingValidation(),
                'role_distribution' => $userModel->getRoleDistribution(),
            ]);
        }

        return view('admin/stats', $data);
    }
}
