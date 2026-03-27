<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class TrainingEnrollmentModel extends Model
{
    protected $table         = 'training_enrollments';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'module_id',
        'user_id',
        'progress_percentage',
        'quiz_score',
        'certificate_issued',
        'completed_at',
    ];
    protected $returnType = 'array';

    /**
     * Count completed modules (>=100%) for one user.
     */
    public function countCompletedByUser(int $userId): int
    {
        return (int) $this->builder()
            ->where('user_id', $userId)
            ->where('progress_percentage >=', 100)
            ->countAllResults();
    }

    /**
     * Return enrollments with module title.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getByUserWithModuleTitles(int $userId, int $limit = 10): array
    {
        $builder = $this->db->table($this->table . ' e');
        $builder->select('e.id, e.module_id, e.user_id, e.progress_percentage, e.quiz_score, e.certificate_issued, e.completed_at, m.title AS module_title');
        $builder->join('training_modules m', 'm.id = e.module_id', 'inner');
        $builder->where('e.user_id', $userId);
        $builder->orderBy('m.created_at', 'DESC');
        $builder->limit(max(1, $limit));

        return $builder->get()->getResultArray();
    }
}
