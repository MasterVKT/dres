<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAnonymousMessagesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'content'    => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('anonymous_messages');
    }

    public function down()
    {
        $this->forge->dropTable('anonymous_messages');
    }
}
