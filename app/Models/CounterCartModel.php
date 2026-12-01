<?php

namespace App\Models;

use CodeIgniter\Model;

class CounterCartModel extends Model
{
    protected $table = 'counter_carts';
    protected $primaryKey = 'cart_id';
    protected $returnType = 'array';
    protected $allowedFields = ['counter_user_id', 'items_json', 'item_count', 'total_amount', 'updated_at'];

    public function getByCounter(int $counterUserId): ?array
    {
        $cart = $this->where('counter_user_id', $counterUserId)->first();

        return $cart ?: null;
    }

    public function saveCart(int $counterUserId, array $items): array
    {
        $itemCount = 0;
        $total = 0;
        foreach ($items as $item) {
            $itemCount += (int) $item['quantity'];
            $total += (float) $item['unit_price'] * (int) $item['quantity'];
        }

        $data = [
            'counter_user_id' => $counterUserId,
            'items_json' => json_encode(array_values($items), JSON_UNESCAPED_UNICODE),
            'item_count' => $itemCount,
            'total_amount' => round($total, 2),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $existing = $this->getByCounter($counterUserId);
        if ($existing) {
            $this->update($existing['cart_id'], $data);
        } else {
            $this->insert($data);
        }

        return $data;
    }

    public function clearCart(int $counterUserId): void
    {
        $this->where('counter_user_id', $counterUserId)->delete();
    }

}
