<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\EventModel;

/**
 * Public events listing.
 */
class Events extends BaseController
{
    public function index()
    {
        $model  = new EventModel();
        $events = $model->orderBy('date_debut', 'ASC')->findAll();
        return view('events/index', ['events' => $events]);
    }
}
