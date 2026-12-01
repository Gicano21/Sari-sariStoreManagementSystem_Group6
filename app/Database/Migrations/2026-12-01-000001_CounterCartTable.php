<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CounterCartTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'cart_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'counter_user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'items_json' => [
                'type' => 'TEXT',
            ],
            'item_count' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'default' => 0,
            ],
            'total_amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
            ],
        ]);
        $this->forge->addKey('cart_id', true);
        $this->forge->addKey('counter_user_id');
        $this->forge->createTable('counter_carts');
    }

    public function down()
    {
        $this->forge->dropTable('counter_carts');
    }
}
