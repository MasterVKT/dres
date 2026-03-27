<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class TrainingModuleModel extends Model
{
    protected $table         = 'training_modules';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'title',
        'description',
        'objectives',
        'content',
        'quiz',
        'created_by',
        'duration_minutes',
    ];
    protected $returnType = 'array';

    /**
     * Return modules created by one user.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getByCreator(int $userId, int $limit = 10): array
    {
        return $this->builder()
            ->where('created_by', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }

    /**
     * Count modules created by one user.
     */
    public function countByCreator(int $userId): int
    {
        return (int) $this->builder()->where('created_by', $userId)->countAllResults();
    }
}
