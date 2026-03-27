<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\SettingModel;

/**
 * Admin: site settings (key figures, audience slots).
 */
class Settings extends BaseController
{
    public function index()
    {
        $model = new SettingModel();
        $data = [
            'key_figures_establishments' => $model->getValue('key_figures_establishments') ?: '480',
            'key_figures_teachers'       => $model->getValue('key_figures_teachers') ?: '11500',
            'key_figures_students'       => $model->getValue('key_figures_students') ?: '240000',
            'audience_slots'             => $model->getValue('audience_slots') ?: '',
        ];
        return view('admin/settings', $data);
    }

    public function save()
    {
        $model = new SettingModel();
        $model->setValue('key_figures_establishments', $this->request->getPost('key_figures_establishments'));
        $model->setValue('key_figures_teachers', $this->request->getPost('key_figures_teachers'));
        $model->setValue('key_figures_students', $this->request->getPost('key_figures_students'));
        $model->setValue('audience_slots', $this->request->getPost('audience_slots'));
        return redirect()->back()->with('success', 'ParamÃ¨tres enregistrÃ©s.');
    }
}





