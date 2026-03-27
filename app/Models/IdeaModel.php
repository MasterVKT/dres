<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class IdeaModel extends Model
{
    protected $table         = 'ideas';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['title', 'content', 'user_id', 'is_anonymous', 'status', 'likes'];
    protected $returnType    = 'array';

    /**
     * Count ideas authored by one user.
     */
    public function countByUser(int $userId): int
    {
        return (int) $this->builder()->where('user_id', $userId)->countAllResults();
    }

    /**
     * Return latest published ideas.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getLatestPublished(int $limit = 5): array
    {
        return $this->builder()
            ->where('status', 'publiee')
            ->orderBy('created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }

    /**
     * Count ideas by status.
     */
    public function countByStatus(string $status): int
    {
        return (int) $this->builder()
            ->where('status', $status)
            ->countAllResults();
    }
}
