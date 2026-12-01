<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;
use RuntimeException;

class InitialData extends Seeder
{
    public function run(): void
    {
        $users = new UserModel();
        $owner = $users->findByCredentials(['username' => 'owner1']);

        if ($owner === null) {
            $owner = $users->createNewUser([
                'username' => 'owner1',
                'name' => 'Owner One',
                'email' => 'owner1@example.com',
                'password' => 'password1',
            ]);
            $users->save($owner);
            $owner = $users->findById((int) $users->getInsertID());
        }

        if ($owner === null) {
            throw new RuntimeException('Unable to load the seeded store owner account.');
        }

        $owner->activate();

        if (! $owner->inGroup('owner')) {
            $owner->addGroup('owner');
        }

        $this->seedData('products', [
            [
                'product_name' => 'Shampoo',
                'category' => 'Personal Care',
                'unit_price' => 5.99,
                'stock_quantity' => 100,
            ],
            [
                'product_name' => 'Soap',
                'category' => 'Personal Care',
                'unit_price' => 2.49,
                'stock_quantity' => 200,
            ],
            [
                'product_name' => 'Toothpaste',
                'category' => 'Personal Care',
                'unit_price' => 3.99,
                'stock_quantity' => 150,
            ],
        ]);

        $this->seedData('sales', [
            [
                'sale_datetime' => date('Y-m-d H:i:s'),
            ],
            [
                'sale_datetime' => date('Y-m-d H:i:s', strtotime('-1 day')),
            ],
        ]);

        $this->seedData('sale_items', [
            [
                'sale_id' => 1,
                'product_id' => 1,
                'quantity_sold' => 1,
                'unit_price_at_sale' => 5.99,
            ],
            [
                'sale_id' => 2,
                'product_id' => 2,
                'quantity_sold' => 1,
                'unit_price_at_sale' => 2.49,
            ],
            [
                'sale_id' => 2,
                'product_id' => 3,
                'quantity_sold' => 1,
                'unit_price_at_sale' => 3.99,
            ],
        ]);
    }

    public function seedData($table, $data)
    {
        echo "Seeding data for table: " . $table . PHP_EOL;
        return $this->db->table($table)->insertBatch($data);
    }
}
