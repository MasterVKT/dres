<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\NewsModel;

/**
 * Admin: CRUD news.
 */
class News extends BaseController
{
    public function index()
    {
        $model = new NewsModel();
        $data['news'] = $model->orderBy('created_at', 'DESC')->findAll();
        return view('admin/news/index', $data);
    }

    public function edit(int $id = 0)
    {
        $model = new NewsModel();
        $item  = $id ? $model->find($id) : null;
        if ($this->request->getMethod() === 'post') {
            $title = $this->request->getPost('title');
            $slug  = url_title($title, '-', true);
            $data  = [
                'title'        => $title,
                'slug'         => $slug,
                'content'      => $this->request->getPost('content'),
                'published_at'=> $this->request->getPost('publish') ? date('Y-m-d H:i:s') : null,
            ];
            if ($id) {
                $model->update($id, $data);
            } else {
                $model->insert($data);
            }
            return redirect()->to('/admin/news')->with('success', $id ? 'ActualitÃ© mise Ã  jour.' : 'ActualitÃ© crÃ©Ã©e.');
        }
        return view('admin/news/form', ['item' => $item]);
    }

    public function delete(int $id)
    {
        (new NewsModel())->delete($id);
        return redirect()->back()->with('success', 'ActualitÃ© supprimÃ©e.');
    }
}





