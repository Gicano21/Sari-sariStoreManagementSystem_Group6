<?php

namespace App\Controllers;

use App\Models\ProductModel;
use Config\Database;

class DashboardController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $user = auth()->user();

        if ($user !== null && $user->inGroup('counter')) {
            return redirect()->to('/counter');
        }
        $isOwner = $user !== null && ($user->inGroup('owner') || $user->inGroup('admin') || $user->inGroup('superadmin'));

        $counterUsers = [];
        $groupsUsers = Database::connect()->table('auth_groups_users')
            ->select('users.id, users.username, users.name, users.active')
            ->join('users', 'users.id = auth_groups_users.user_id')
            ->where('auth_groups_users.group', 'counter')
            ->orderBy('users.username', 'ASC')
            ->get()
            ->getResultArray();
        $counterUsers = $groupsUsers;

        $dailyCounterSales = [];
        if ($isOwner) {
            $today = date('Y-m-d 00:00:00');
            $tomorrow = date('Y-m-d 00:00:00', strtotime('+1 day'));
            $dailyCounterSales = Database::connect()->table('sales s')
                ->select(
                    "COALESCE(NULLIF(u.name, ''), u.username, 'Unknown counter') AS counter_name, COUNT(DISTINCT s.sale_id) AS sale_count, COALESCE(SUM(si.quantity_sold), 0) AS items_sold, COALESCE(SUM(si.quantity_sold * si.unit_price_at_sale), 0) AS total_sales",
                    false
                )
                ->join('users u', 'u.id = s.counter_user_id', 'left')
                ->join('sale_items si', 'si.sale_id = s.sale_id', 'left')
                ->where('s.counter_user_id IS NOT NULL', null, false)
                ->where('s.sale_datetime >=', $today)
                ->where('s.sale_datetime <', $tomorrow)
                ->groupBy(['s.counter_user_id', 'u.name', 'u.username'])
                ->orderBy('total_sales', 'DESC')
                ->get()
                ->getResultArray();
        }

        return view('pages/dashboard', [
            'products' => $productModel->getProducts(),
            'productCount' => $productModel->getProductCount(),
            'stockCount' => $productModel->getStockCount(),
            'isOwnerLoggedIn' => $isOwner,
            'ownerName' => $user?->name ?: ($user?->username ?? ''),
            'counterUsers' => $counterUsers,
            'dailyCounterSales' => $dailyCounterSales,
        ]);
    }
}
