<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for file_deposits table (dépôts de fichiers par les personnels).
 */
class FileDepositModel extends Model
{
    protected $table            = 'file_deposits';
    protected $primaryKey      = 'id';
    protected $useAutoIncrement = true;
    protected $returnType      = 'array';
    protected $useSoftDeletes  = false;
    protected $allowedFields   = [
        'user_id',
        'service_cible',
        'files',
        'message',
        'statut',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $dateFormat   = 'datetime';

    /**
     * Count file deposits for one user.
     */
    public function countByUser(int $userId): int
    {
        return (int) $this->builder()->where('user_id', $userId)->countAllResults();
    }

    /**
     * Return latest deposits for one user.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecentByUser(int $userId, int $limit = 8): array
    {
        return $this->builder()
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }
}
