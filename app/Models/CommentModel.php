<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table         = 'comments';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['resource_id', 'user_id', 'content', 'is_moderated'];
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Return pending disciplinary comments available to an inspector scope.
     *
     * @param list<string> $disciplines
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPendingDisciplinaryForInspector(array $disciplines, bool $isAdmin = false, int $limit = 15): array
    {
        $builder = $this->db->table($this->table . ' c');
        $builder->select('c.id, c.resource_id, c.user_id, c.content, c.created_at, r.title AS resource_title, r.discipline');
        $builder->join('resources r', 'r.id = c.resource_id', 'inner');
        $builder->where('c.is_moderated', 0);
        $builder->where('r.type', 'disciplinary');
        $builder->where('r.is_published', 1);

        if (! $isAdmin) {
            if ($disciplines === []) {
                return [];
            }
            $builder->whereIn('r.discipline', $disciplines);
        }

        return $builder
            ->orderBy('c.created_at', 'DESC')
            ->limit(max(1, $limit))
            ->get()
            ->getResultArray();
    }

    /**
     * Count pending disciplinary comments available to an inspector scope.
     *
     * @param list<string> $disciplines
     */
    public function countPendingDisciplinaryForInspector(array $disciplines, bool $isAdmin = false): int
    {
        $builder = $this->db->table($this->table . ' c');
        $builder->join('resources r', 'r.id = c.resource_id', 'inner');
        $builder->where('c.is_moderated', 0);
        $builder->where('r.type', 'disciplinary');
        $builder->where('r.is_published', 1);

        if (! $isAdmin) {
            if ($disciplines === []) {
                return 0;
            }
            $builder->whereIn('r.discipline', $disciplines);
        }

        return (int) $builder->countAllResults();
    }

    /**
     * Return one comment with linked resource metadata.
     *
     * @return array<string, mixed>|null
     */
    public function getWithResource(int $commentId): ?array
    {
        $builder = $this->db->table($this->table . ' c');
        $builder->select('c.id, c.resource_id, c.user_id, c.content, c.is_moderated, c.created_at, r.type, r.title AS resource_title, r.discipline');
        $builder->join('resources r', 'r.id = c.resource_id', 'inner');
        $builder->where('c.id', $commentId);

        $row = $builder->get()->getRowArray();

        return is_array($row) ? $row : null;
    }
}
