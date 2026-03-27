<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\EstablishmentModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Public map: list view and JSON data for filters.
 */
class Map extends BaseController
{
    public function index()
    {
        $model = new EstablishmentModel();
        $data['establishments'] = $model->where('latitude IS NOT NULL')->where('longitude IS NOT NULL')->findAll();
        return view('map/public', $data);
    }

    /**
     * Return establishments as JSON (optional filters: departement, type).
     */
    public function data(): ResponseInterface
    {
        $model = new EstablishmentModel();
        $model->where('latitude IS NOT NULL')->where('longitude IS NOT NULL');
        $dep = $this->request->getGet('departement');
        if ($dep !== null && $dep !== '') {
            $model->where('departement', $dep);
        }
        $type = $this->request->getGet('type');
        if ($type !== null && $type !== '') {
            $model->where('type', $type);
        }
        $establishments = $model->findAll();
        return $this->response->setJSON($establishments);
    }
}
