<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\EstablishmentModel;

/**
 * Admin: CRUD establishments for map.
 */
class Map extends BaseController
{
    public function index()
    {
        $model = new EstablishmentModel();
        $data['establishments'] = $model->orderBy('nom')->findAll();
        return view('admin/map', $data);
    }

    public function add()
    {
        $model = new EstablishmentModel();
        $data = [
            'nom'         => $this->request->getPost('nom'),
            'type'        => $this->request->getPost('type'),
            'departement' => $this->request->getPost('departement'),
            'latitude'    => $this->request->getPost('latitude') ?: null,
            'longitude'   => $this->request->getPost('longitude') ?: null,
            'effectif'    => $this->request->getPost('effectif') ? (int) $this->request->getPost('effectif') : null,
            'contact'     => $this->request->getPost('contact') ?: null,
        ];
        $model->insert($data);
        return redirect()->to('/admin/map')->with('success', 'Ã‰tablissement ajoutÃ©.');
    }

    public function edit(int $id)
    {
        $model = new EstablishmentModel();
        $est   = $model->find($id);
        if (! $est) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if ($this->request->getMethod() === 'post') {
            $model->update($id, [
                'nom'         => $this->request->getPost('nom'),
                'type'        => $this->request->getPost('type'),
                'departement' => $this->request->getPost('departement'),
                'latitude'    => $this->request->getPost('latitude') ?: null,
                'longitude'   => $this->request->getPost('longitude') ?: null,
                'effectif'    => $this->request->getPost('effectif') ?: null,
                'contact'     => $this->request->getPost('contact') ?: null,
            ]);
            return redirect()->to('/admin/map')->with('success', 'Ã‰tablissement mis Ã  jour.');
        }
        return view('admin/map_edit', ['establishment' => $est]);
    }

    public function delete(int $id)
    {
        $model = new EstablishmentModel();
        if ($model->find($id)) {
            $model->delete($id);
        }
        return redirect()->back()->with('success', 'Ã‰tablissement supprimÃ©.');
    }
}





