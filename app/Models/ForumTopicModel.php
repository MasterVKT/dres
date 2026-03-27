<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ForumTopicModel extends Model
{
    protected $table         = 'forum_topics';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['category_id', 'title', 'author_id', 'status', 'is_pinned', 'views', 'replies', 'last_post_at', 'moderated_by', 'moderated_at'];
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Count topics authored by one user.
     */
    public function countByAuthor(int $userId): int
    {
        return (int) $this->builder()->where('author_id', $userId)->where('status !=', 'hidden')->countAllResults();
    }

    /**
     * Return visible topics for one active category.
     *
     * @return list<array<string, mixed>>
     */
    public function getVisibleByCategory(int $categoryId): array
    {
        return $this->baseTopicBuilder()
            ->select('forum_topics.*, forum_categories.name AS category_name')
            ->join('forum_categories', 'forum_categories.id = forum_topics.category_id')
            ->where('forum_topics.category_id', $categoryId)
            ->where('forum_categories.is_active', 1)
            ->whereIn('forum_topics.status', ['visible', 'locked'])
            ->orderBy('forum_topics.is_pinned', 'DESC')
            ->orderBy('forum_topics.last_post_at', 'DESC')
            ->orderBy('forum_topics.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Return one visible topic detail.
     */
    public function getVisibleTopicDetail(int $topicId): ?array
    {
        $row = $this->baseTopicBuilder()
            ->select('forum_topics.*, forum_categories.name AS category_name, forum_categories.is_active')
            ->join('forum_categories', 'forum_categories.id = forum_topics.category_id')
            ->where('forum_topics.id', $topicId)
            ->where('forum_categories.is_active', 1)
            ->whereIn('forum_topics.status', ['visible', 'locked'])
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }

    /**
     * Return admin topic listing with filters.
     *
     * @param array<string, mixed> $filters
     * @return list<array<string, mixed>>
     */
    public function getAdminTopics(array $filters = []): array
    {
        $builder = $this->baseTopicBuilder()
            ->select('forum_topics.*, forum_categories.name AS category_name')
            ->join('forum_categories', 'forum_categories.id = forum_topics.category_id', 'left');

        if (! empty($filters['category_id'])) {
            $builder->where('forum_topics.category_id', (int) $filters['category_id']);
        }
        if (! empty($filters['status'])) {
            $builder->where('forum_topics.status', (string) $filters['status']);
        }
        if (! empty($filters['author'])) {
            $author = trim((string) $filters['author']);
            $builder->groupStart()
                ->like('users.email', $author)
                ->orLike('profiles.nom', $author)
                ->orLike('profiles.prenom', $author)
                ->groupEnd();
        }
        if (! empty($filters['date_from'])) {
            $builder->where('DATE(forum_topics.created_at) >=', (string) $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $builder->where('DATE(forum_topics.created_at) <=', (string) $filters['date_to']);
        }

        return $builder
            ->orderBy('forum_topics.is_pinned', 'DESC')
            ->orderBy('forum_topics.last_post_at', 'DESC')
            ->orderBy('forum_topics.created_at', 'DESC')
            ->get(25)
            ->getResultArray();
    }

    /**
     * Recalculate visible reply count and latest activity for one topic.
     */
    public function syncVisibleReplyCount(int $topicId): void
    {
        $postStats = $this->db->table('forum_posts')
            ->select('COUNT(*) AS total, MAX(created_at) AS latest_post_at')
            ->where('topic_id', $topicId)
            ->where('status', 'visible')
            ->get()
            ->getRowArray();

        $topic = $this->find($topicId);
        if (! is_array($topic)) {
            return;
        }

        $visibleCount = (int) ($postStats['total'] ?? 0);
        $this->update($topicId, [
            'replies' => max(0, $visibleCount - 1),
            'last_post_at' => $postStats['latest_post_at'] ?: ($topic['created_at'] ?? date('Y-m-d H:i:s')),
        ]);
    }

    /**
     * Count topics by status.
     */
    public function countByStatus(string $status): int
    {
        return (int) $this->builder()->where('status', $status)->countAllResults();
    }

    /**
     * Count visible topics.
     */
    public function countVisibleTopics(): int
    {
        return (int) $this->builder()->whereIn('status', ['visible', 'locked'])->countAllResults();
    }

    /**
     * Build base topic query with author joins.
     */
    private function baseTopicBuilder()
    {
        return $this->builder()
            ->select("forum_topics.*, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(profiles.prenom, ''), ' ', COALESCE(profiles.nom, ''))), ''), users.email) AS author_name")
            ->join('users', 'users.id = forum_topics.author_id', 'left')
            ->join('profiles', 'profiles.user_id = users.id', 'left');
    }
}
