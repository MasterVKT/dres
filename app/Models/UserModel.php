<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'matricule',
        'email',
        'password',
        'role',
        'photo',
        'is_active',
        'profile_completion_percentage',
        'profile_is_complete',
        'profile_review_status',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    /**
     * Count users by role.
     */
    public function countByRole(string $role): int
    {
        return (int) $this->builder()->where('role', $role)->countAllResults();
    }

    /**
     * Return role distribution with counts.
     *
     * @return array<int, array{role:string,total:string|int}>
     */
    public function getRoleDistribution(): array
    {
        return $this->builder()
            ->select('role, COUNT(*) AS total')
            ->groupBy('role')
            ->orderBy('role', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Count pending accounts waiting for activation.
     */
    public function countPendingValidation(): int
    {
        return (int) $this->builder()
            ->where('is_active', 0)
            ->countAllResults();
    }

    /**
     * Count users with complete profiles.
     */
    public function countCompleteProfiles(): int
    {
        return (int) $this->builder()
            ->where('profile_is_complete', 1)
            ->countAllResults();
    }
}
