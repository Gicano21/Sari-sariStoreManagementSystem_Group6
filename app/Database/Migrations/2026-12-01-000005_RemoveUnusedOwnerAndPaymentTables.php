<?php

namespace App\Database\Migrations;

use App\Models\UserModel;
use CodeIgniter\Database\Migration;
use RuntimeException;

class RemoveUnusedOwnerAndPaymentTables extends Migration
{
    public function up(): void
    {
        $this->migrateLegacyOwners();

        if ($this->db->tableExists('payments')) {
            $this->forge->dropTable('payments');
        }

        if ($this->db->tableExists('sales')) {
            foreach ($this->db->getForeignKeyData('sales') as $foreignKey) {
                if (in_array('owner_id', $foreignKey->column_name, true)) {
                    $this->forge->dropForeignKey('sales', $foreignKey->constraint_name);
                }
            }

            if ($this->db->fieldExists('owner_id', 'sales')) {
                $this->forge->dropColumn('sales', 'owner_id');
            }
        }

        if ($this->db->tableExists('store_owners')) {
            $this->forge->dropTable('store_owners');
        }
    }

    private function migrateLegacyOwners(): void
    {
        if (! $this->db->tableExists('store_owners')) {
            return;
        }

        $users = new UserModel();
        $owners = $this->db->table('store_owners')->get()->getResultArray();

        foreach ($owners as $legacyOwner) {
            $user = $users->findByCredentials(['username' => $legacyOwner['username']])
                ?? $users->findByCredentials(['email' => $legacyOwner['email']]);

            if ($user === null) {
                $user = $users->createNewUser([
                    'username' => $legacyOwner['username'],
                    'name' => $legacyOwner['name'],
                    'email' => $legacyOwner['email'],
                    'password_hash' => $legacyOwner['password'],
                ]);
                $users->save($user);
                $user = $users->findById((int) $users->getInsertID());
            }

            if ($user === null) {
                throw new RuntimeException('Unable to migrate a legacy store owner into the users table.');
            }

            if (! $user->inGroup('owner')) {
                $user->addGroup('owner');
            }

            $user->activate();
        }
    }

    public function down(): void
    {
        if (! $this->db->tableExists('store_owners')) {
            $this->forge->addField([
                'owner_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'username' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                ],
                'password' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'name' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'email' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
            ]);
            $this->forge->addKey('owner_id', true);
            $this->forge->createTable('store_owners');
        }

        if ($this->db->tableExists('sales') && ! $this->db->fieldExists('owner_id', 'sales')) {
            $this->forge->addColumn('sales', [
                'owner_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
            ]);
            $this->forge->addForeignKey('owner_id', 'store_owners', 'owner_id', 'CASCADE', 'CASCADE');
            $this->forge->processIndexes('sales');
        }

        if (! $this->db->tableExists('payments')) {
            $this->forge->addField([
                'payment_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'sale_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'payment_method' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'amount_paid' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
                ],
            ]);
            $this->forge->addKey('payment_id', true);
            $this->forge->addForeignKey('sale_id', 'sales', 'sale_id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('payments');
        }
    }
}
