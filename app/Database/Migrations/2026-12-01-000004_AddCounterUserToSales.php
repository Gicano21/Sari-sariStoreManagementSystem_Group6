<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCounterUserToSales extends Migration
{
    private const FOREIGN_KEY = 'fk_sales_counter_user';

    public function up()
    {
        $this->forge->addColumn('sales', [
            'counter_user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
        ]);
        $this->forge->addForeignKey(
            'counter_user_id',
            'users',
            'id',
            'CASCADE',
            'SET NULL',
            self::FOREIGN_KEY
        );
        $this->forge->processIndexes('sales');
    }

    public function down()
    {
        $this->forge->dropForeignKey('sales', self::FOREIGN_KEY);
        $this->forge->dropColumn('sales', 'counter_user_id');
    }
}
