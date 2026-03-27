<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ResourceDownloadModel extends Model
{
    protected $table         = 'resource_download_logs';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'resource_id',
        'user_id',
        'ip_address',
        'user_agent',
        'downloaded_at',
    ];
    protected $returnType = 'array';

    /**
     * Count downloads performed by one user.
     */
    public function countByUser(int $userId): int
    {
        try {
            return (int) $this->builder()->where('user_id', $userId)->countAllResults();
        } catch (\Throwable $exception) {
            log_message('warning', 'resource_download_logs unavailable in countByUser: {message}', ['message' => $exception->getMessage()]);

            return 0;
        }
    }

    /**
     * Return monthly counts (YYYY-MM => total) for one user from a date.
     *
     * @return array<int, array{month_key:string,total:string|int}>
     */
    public function getMonthlyCountsByUserSince(int $userId, string $startDate): array
    {
        try {
            return $this->builder()
                ->select("DATE_FORMAT(downloaded_at, '%Y-%m') AS month_key, COUNT(*) AS total", false)
                ->where('user_id', $userId)
                ->where('downloaded_at >=', $startDate)
                ->groupBy("DATE_FORMAT(downloaded_at, '%Y-%m')", false)
                ->orderBy('month_key', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $exception) {
            log_message('warning', 'resource_download_logs unavailable in getMonthlyCountsByUserSince: {message}', ['message' => $exception->getMessage()]);

            return [];
        }
    }
}
