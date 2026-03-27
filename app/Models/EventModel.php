<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for events table (événements / calendrier).
 */
class EventModel extends Model
{
    protected $table            = 'events';
    protected $primaryKey      = 'id';
    protected $useAutoIncrement = true;
    protected $returnType      = 'array';
    protected $useSoftDeletes  = false;
    protected $allowedFields   = [
        'title',
        'description',
        'date_debut',
        'date_fin',
        'location',
    ];
    protected $useTimestamps = false;

    /**
     * Return upcoming events from today.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getUpcoming(int $limit = 5): array
    {
        return $this->builder()
            ->where('date_debut >=', date('Y-m-d'))
            ->orderBy('date_debut', 'ASC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }
}
