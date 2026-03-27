<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for dossier_tracking table (suivi de dossiers).
 */
class DossierTrackingModel extends Model
{
    protected $table            = 'dossier_tracking';
    protected $primaryKey      = 'id';
    protected $useAutoIncrement = true;
    protected $returnType      = 'array';
    protected $useSoftDeletes  = false;
    protected $allowedFields   = [
        'reference',
        'categorie',
        'nom_demandeur',
        'statut',
        'etape_actuelle',
        'historique',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $dateFormat   = 'datetime';

    /**
     * Count dossiers filtered by status list.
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
     * Return recent dossiers.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecent(int $limit = 10): array
    {
        return $this->builder()
            ->orderBy('created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }
}
