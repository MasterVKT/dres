<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ForumCategoryModel extends Model
{
    protected $table         = 'forum_categories';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'slug', 'description', 'sort_order', 'is_active'];
    protected $returnType    = 'array';

    /**
     * Return active categories with visible topic metrics.
     *
     * @return list<array<string, mixed>>
     */
    public function getActiveWithStats(): array
    {
        return $this->builder()
            ->select('forum_categories.*, COUNT(DISTINCT forum_topics.id) AS topics_count, MAX(COALESCE(forum_topics.last_post_at, forum_topics.created_at)) AS latest_activity_at')
            ->join('forum_topics', "forum_topics.category_id = forum_categories.id AND forum_topics.status != 'hidden'", 'left')
            ->where('forum_categories.is_active', 1)
            ->groupBy('forum_categories.id')
            ->orderBy('forum_categories.sort_order', 'ASC')
            ->orderBy('forum_categories.name', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Return all categories with admin metrics.
     *
     * @return list<array<string, mixed>>
     */
    public function getAdminListWithStats(): array
    {
        return $this->builder()
            ->select("forum_categories.*, COUNT(DISTINCT forum_topics.id) AS topics_count, SUM(CASE WHEN forum_topics.status != 'hidden' THEN 1 ELSE 0 END) AS visible_topics_count")
            ->join('forum_topics', 'forum_topics.category_id = forum_categories.id', 'left')
            ->groupBy('forum_categories.id')
            ->orderBy('forum_categories.sort_order', 'ASC')
            ->orderBy('forum_categories.name', 'ASC')
            ->get()
            ->getResultArray();
    }
}
