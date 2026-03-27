<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for audience_requests table (demandes d'audience).
 */
class AudienceRequestModel extends Model
{
    protected $table            = 'audience_requests';
    protected $primaryKey      = 'id';
    protected $useAutoIncrement = true;
    protected $returnType      = 'array';
    protected $useSoftDeletes  = false;
    protected $allowedFields   = [
        'nom',
        'telephone',
        'whatsapp',
        'motif',
        'date_souhaitee',
        'statut',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $dateFormat   = 'datetime';

    /**
     * Count requests filtered by status list.
     *
     * @param list<string> $statuses
     */
    public function countByStatuses(array $statuses): int
    {
        $builder = $this->builder();
        if ($statuses !== []) {
            $builder->whereIn('statut', $statuses);
        }

        return (int) $builder->countAllResults();
    }

    /**
     * Return recent audience requests.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecent(int $limit = 8): array
    {
        return $this->builder()
            ->orderBy('created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }
}
