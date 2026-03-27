<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\EventModel;

/**
 * Admin: CRUD events.
 */
class Events extends BaseController
{
    public function index()
    {
        $model = new EventModel();
        $data['events'] = $model->orderBy('date_debut', 'ASC')->findAll();
        return view('admin/events/index', $data);
    }

    public function edit(int $id = 0)
    {
        $model = new EventModel();
        $item  = $id ? $model->find($id) : null;
        if ($this->request->getMethod() === 'post') {
            $data = [
                'title'       => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'date_debut'  => $this->request->getPost('date_debut'),
                'date_fin'    => $this->request->getPost('date_fin') ?: null,
                'location'    => $this->request->getPost('location') ?: null,
            ];
            if ($id) {
                $model->update($id, $data);
            } else {
                $model->insert($data);
            }
            return redirect()->to('/admin/events')->with('success', $id ? 'Ã‰vÃ©nement mis Ã  jour.' : 'Ã‰vÃ©nement crÃ©Ã©.');
        }
        return view('admin/events/form', ['item' => $item]);
    }

    public function delete(int $id)
    {
        (new EventModel())->delete($id);
        return redirect()->back()->with('success', 'Ã‰vÃ©nement supprimÃ©.');
    }
}





