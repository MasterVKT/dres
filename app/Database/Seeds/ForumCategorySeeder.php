<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ForumCategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Pedagogique', 'slug' => 'pedagogique', 'description' => 'Echanges sur les pratiques d enseignement, les disciplines et l animation pedagogique.', 'sort_order' => 1, 'is_active' => 1],
            ['name' => 'Administratif', 'slug' => 'administratif', 'description' => 'Questions de procedures, services et circulation des informations administratives.', 'sort_order' => 2, 'is_active' => 1],
            ['name' => 'Bonnes pratiques', 'slug' => 'bonnes-pratiques', 'description' => 'Retours d experience, astuces terrain et initiatives inspirantes.', 'sort_order' => 3, 'is_active' => 1],
        ];
        $this->db->table('forum_categories')->insertBatch($data);
    }
}
