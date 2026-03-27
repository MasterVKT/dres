<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AudienceRequestModel;
use App\Models\DossierTrackingModel;

/**
 * Back-office services management: audiences and dossier tracking.
 */
class Services extends BaseController
{
    /**
     * Show audience requests list.
     */
    public function audiences()
    {
        $model = new AudienceRequestModel();

        return view('admin/audiences', [
            'requests' => $model->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    /**
     * Update audience request status.
     */
    public function updateAudience(int $id)
    {
        $model   = new AudienceRequestModel();
        $request = $model->find($id);
        if (! $request) {
            return redirect()->back();
        }

        $status = (string) $this->request->getPost('statut');
        if (! in_array($status, ['nouvelle', 'confirmee', 'traitee'], true)) {
            return redirect()->back()->with('error', 'Statut de demande invalide.');
        }

        $model->update($id, ['statut' => $status]);

        return redirect()->back()->with('success', 'Statut de demande mis a jour.');
    }

    /**
     * Show dossier tracking list.
     */
    public function dossiers()
    {
        $model = new DossierTrackingModel();

        return view('admin/dossiers', [
            'dossiers' => $model->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    /**
     * Update dossier status and current step.
     */
    public function updateDossier(int $id)
    {
        $model   = new DossierTrackingModel();
        $dossier = $model->find($id);
        if (! $dossier) {
            return redirect()->back();
        }

        $status = (string) $this->request->getPost('statut');
        $step   = (string) $this->request->getPost('etape_actuelle');
        if (! in_array($status, ['recu', 'en_traitement', 'valide', 'rejete'], true)) {
            return redirect()->back()->with('error', 'Statut de dossier invalide.');
        }

        $model->update($id, [
            'statut'         => $status,
            'etape_actuelle' => trim($step) !== '' ? trim($step) : null,
        ]);

        return redirect()->back()->with('success', 'Dossier mis a jour.');
    }
}
