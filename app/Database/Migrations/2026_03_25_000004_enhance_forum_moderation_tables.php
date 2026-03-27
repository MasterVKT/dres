<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnhanceForumModerationTables extends Migration
{
    public function up()
    {
        $this->forge->addColumn('forum_categories', [
            'description' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'slug',
            ],
            'sort_order' => [
                'type' => 'INT',
                'default' => 0,
                'after' => 'description',
            ],
            'is_active' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
                'after' => 'sort_order',
            ],
        ]);

        $this->forge->addColumn('forum_topics', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['visible', 'hidden', 'locked'],
                'default' => 'visible',
                'after' => 'author_id',
            ],
            'is_pinned' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'after' => 'status',
            ],
            'moderated_by' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'null' => true,
                'after' => 'is_pinned',
            ],
            'moderated_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'moderated_by',
            ],
        ]);
        $this->forge->addForeignKey('moderated_by', 'users', 'id', '', 'SET NULL');
        $this->forge->processIndexes('forum_topics');

        $this->forge->addColumn('forum_posts', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['visible', 'hidden'],
                'default' => 'visible',
                'after' => 'author_id',
            ],
            'moderated_by' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'null' => true,
                'after' => 'status',
            ],
            'moderated_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'moderated_by',
            ],
        ]);
        $this->forge->addForeignKey('moderated_by', 'users', 'id', '', 'SET NULL');
        $this->forge->processIndexes('forum_posts');

        $defaultCategories = [
            'pedagogique' => [
                'name' => 'Pedagogique',
                'description' => 'Echanges sur les pratiques d enseignement, les disciplines, les sequences et l accompagnement pedagogique.',
                'sort_order' => 1,
            ],
            'administratif' => [
                'name' => 'Administratif',
                'description' => 'Questions de procedures, organisation des services, dossiers et vie administrative du personnel.',
                'sort_order' => 2,
            ],
            'bonnes-pratiques' => [
                'name' => 'Bonnes pratiques',
                'description' => 'Partage d initiatives, retours d experience et solutions qui fonctionnent sur le terrain.',
                'sort_order' => 3,
            ],
        ];

        foreach ($defaultCategories as $slug => $category) {
            $existing = $this->db->table('forum_categories')->where('slug', $slug)->get()->getRowArray();
            if ($existing !== null) {
                $this->db->table('forum_categories')
                    ->where('id', $existing['id'])
                    ->update([
                        'name' => $category['name'],
                        'description' => $category['description'],
                        'sort_order' => $category['sort_order'],
                        'is_active' => 1,
                    ]);
                continue;
            }

            $this->db->table('forum_categories')->insert([
                'name' => $category['name'],
                'slug' => $slug,
                'description' => $category['description'],
                'sort_order' => $category['sort_order'],
                'is_active' => 1,
            ]);
        }

        $topics = $this->db->table('forum_topics')->select('id, created_at')->get()->getResultArray();
        foreach ($topics as $topic) {
            $visiblePosts = $this->db->table('forum_posts')
                ->select('COUNT(*) AS total, MAX(created_at) AS latest_post_at')
                ->where('topic_id', (int) $topic['id'])
                ->where('status', 'visible')
                ->get()
                ->getRowArray();

            $visibleCount = (int) ($visiblePosts['total'] ?? 0);
            $latestPostAt = $visiblePosts['latest_post_at'] ?? null;

            $this->db->table('forum_topics')
                ->where('id', (int) $topic['id'])
                ->update([
                    'replies' => max(0, $visibleCount - 1),
                    'last_post_at' => $latestPostAt ?: ($topic['created_at'] ?? date('Y-m-d H:i:s')),
                ]);
        }
    }

    public function down()
    {
        $this->forge->dropForeignKey('forum_topics', 'forum_topics_moderated_by_foreign');
        $this->forge->dropForeignKey('forum_posts', 'forum_posts_moderated_by_foreign');

        $this->forge->dropColumn('forum_posts', ['status', 'moderated_by', 'moderated_at']);
        $this->forge->dropColumn('forum_topics', ['status', 'is_pinned', 'moderated_by', 'moderated_at']);
        $this->forge->dropColumn('forum_categories', ['description', 'sort_order', 'is_active']);
    }
}
