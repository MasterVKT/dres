<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ForumPostModel extends Model
{
    protected $table         = 'forum_posts';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['topic_id', 'author_id', 'content', 'status', 'moderated_by', 'moderated_at'];
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Count posts authored by one user.
     */
    public function countByAuthor(int $userId): int
    {
        return (int) $this->builder()->where('author_id', $userId)->where('status', 'visible')->countAllResults();
    }

    /**
     * Return visible posts for one topic.
     *
     * @return list<array<string, mixed>>
     */
    public function getVisibleByTopic(int $topicId): array
    {
        return $this->basePostBuilder()
            ->where('forum_posts.topic_id', $topicId)
            ->where('forum_posts.status', 'visible')
            ->orderBy('forum_posts.created_at', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Return admin posts with filters.
     *
     * @param array<string, mixed> $filters
     * @return list<array<string, mixed>>
     */
    public function getAdminPosts(array $filters = []): array
    {
        $builder = $this->basePostBuilder()
            ->select('forum_posts.*, forum_topics.title AS topic_title, forum_topics.status AS topic_status, forum_topics.category_id, forum_categories.name AS category_name')
            ->join('forum_topics', 'forum_topics.id = forum_posts.topic_id', 'left')
            ->join('forum_categories', 'forum_categories.id = forum_topics.category_id', 'left');

        if (! empty($filters['category_id'])) {
            $builder->where('forum_topics.category_id', (int) $filters['category_id']);
        }
        if (! empty($filters['topic_id'])) {
            $builder->where('forum_posts.topic_id', (int) $filters['topic_id']);
        }
        if (! empty($filters['status'])) {
            $builder->where('forum_posts.status', (string) $filters['status']);
        }
        if (! empty($filters['author'])) {
            $author = trim((string) $filters['author']);
            $builder->groupStart()
                ->like('users.email', $author)
                ->orLike('profiles.nom', $author)
                ->orLike('profiles.prenom', $author)
                ->groupEnd();
        }

        return $builder
            ->orderBy('forum_posts.created_at', 'DESC')
            ->get(25)
            ->getResultArray();
    }

    /**
     * Return whether one post is the opening post of its topic.
     */
    public function isOpeningPost(int $postId): bool
    {
        $post = $this->find($postId);
        if (! is_array($post)) {
            return false;
        }

        $firstPost = $this->builder()
            ->select('id')
            ->where('topic_id', (int) $post['topic_id'])
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->get(1)
            ->getRowArray();

        return is_array($firstPost) && (int) $firstPost['id'] === $postId;
    }

    /**
     * Count posts by status.
     */
    public function countByStatus(string $status): int
    {
        return (int) $this->builder()->where('status', $status)->countAllResults();
    }

    /**
     * Build base post query with author joins.
     */
    private function basePostBuilder()
    {
        return $this->builder()
            ->select("forum_posts.*, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(profiles.prenom, ''), ' ', COALESCE(profiles.nom, ''))), ''), users.email) AS author_name")
            ->join('users', 'users.id = forum_posts.author_id', 'left')
            ->join('profiles', 'profiles.user_id = users.id', 'left');
    }
}
