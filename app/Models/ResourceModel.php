<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ResourceModel extends Model
{
    protected $table         = 'resources';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'type',
        'title',
        'description',
        'discipline',
        'niveau',
        'files',
        'uploaded_by',
        'is_published',
        'views',
        'downloads',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Return published resources, optionally filtered by type.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPublished(?string $type = null): array
    {
        $builder = $this->builder();
        $builder->where('is_published', 1);
        if ($type !== null && $type !== '') {
            $builder->where('type', $type);
        }

        return $builder->orderBy('created_at', 'DESC')->get()->getResultArray();
    }

    /**
     * Return latest published resources.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getLatestPublished(int $limit = 6, ?string $type = null): array
    {
        $builder = $this->builder();
        $builder->where('is_published', 1);
        if ($type !== null && $type !== '') {
            $builder->where('type', $type);
        }

        return $builder
            ->orderBy('created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }

    /**
     * Return resources uploaded by one user.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getByUploader(int $userId, ?string $type = null, int $limit = 20): array
    {
        $builder = $this->builder();
        $builder->where('uploaded_by', $userId);
        if ($type !== null && $type !== '') {
            $builder->where('type', $type);
        }

        return $builder
            ->orderBy('created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }

    /**
     * Count resources uploaded by one user.
     */
    public function countByUploader(int $userId, ?string $type = null): int
    {
        $builder = $this->builder();
        $builder->where('uploaded_by', $userId);
        if ($type !== null && $type !== '') {
            $builder->where('type', $type);
        }

        return (int) $builder->countAllResults();
    }

    /**
     * Count published disciplinary resources for discipline scope.
     *
     * @param list<string> $disciplines
     */
    public function countPublishedDisciplinaryByDisciplines(array $disciplines, bool $isAdmin = false): int
    {
        $builder = $this->builder();
        $builder->where('is_published', 1)->where('type', 'disciplinary');
        if (! $isAdmin) {
            if ($disciplines === []) {
                return 0;
            }
            $builder->whereIn('discipline', $disciplines);
        }

        return (int) $builder->countAllResults();
    }

    /**
     * Sum downloads for published disciplinary resources in discipline scope.
     *
     * @param list<string> $disciplines
     */
    public function sumPublishedDisciplinaryDownloadsByDisciplines(array $disciplines, bool $isAdmin = false): int
    {
        $builder = $this->builder();
        $builder->selectSum('downloads');
        $builder->where('is_published', 1)->where('type', 'disciplinary');
        if (! $isAdmin) {
            if ($disciplines === []) {
                return 0;
            }
            $builder->whereIn('discipline', $disciplines);
        }

        return (int) ($builder->get()->getRow()->downloads ?? 0);
    }

    /**
     * Count resources by type.
     */
    public function countByType(string $type, ?bool $publishedOnly = null): int
    {
        $builder = $this->builder()->where('type', $type);
        if ($publishedOnly !== null) {
            $builder->where('is_published', $publishedOnly ? 1 : 0);
        }

        return (int) $builder->countAllResults();
    }

    /**
     * Return latest resources by type.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getLatestByType(string $type, int $limit = 10): array
    {
        return $this->builder()
            ->where('type', $type)
            ->orderBy('created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }

    /**
     * Return resources for admin list filtered by type and uploader.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAdminList(?string $type = null, ?int $uploadedBy = null, int $limit = 100): array
    {
        $builder = $this->builder();
        if ($type !== null && $type !== '') {
            $builder->where('type', $type);
        }
        if ($uploadedBy !== null) {
            $builder->where('uploaded_by', $uploadedBy);
        }

        return $builder
            ->orderBy('created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }
}
