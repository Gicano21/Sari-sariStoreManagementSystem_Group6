<?php

namespace App\Controllers;

use App\Models\CounterCartModel;
use App\Models\ProductModel;
use App\Models\SaleModel;
use Config\Database;

class CounterController extends BaseController
{
    public function index()
    {
        if (! $this->isCounter()) {
            return redirect()->to('/dashboard')->with('error', 'Counter access is only available to counter accounts.');
        }

        $productModel = new ProductModel();
        $cart = $this->cartItems();

        return view('pages/counter', [
            'products' => $productModel->getProducts(),
            'cart' => $cart,
            'total' => $this->cartTotal($cart),
            'counterName' => auth()->user()->username,
        ]);
    }

    public function addToCart()
    {
        if (! $this->isCounter()) {
            return redirect()->to('/dashboard')->with('error', 'Counter access is only available to counter accounts.');
        }

        $productId = (int) $this->request->getPost('product_id');
        $quantity = (int) $this->request->getPost('quantity');
        if ($quantity < 1) {
            $quantity = 1;
        }

        $product = (new ProductModel())->find($productId);
        if (! $product) {
            return redirect()->to('/counter')->with('error', 'Product not found.');
        }

        $items = $this->cartItems();
        $found = false;
        foreach ($items as &$item) {
            if ((int) $item['product_id'] === $productId) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        unset($item);

        if (! $found) {
            $items[] = [
                'product_id' => $productId,
                'product_name' => $product['product_name'],
                'quantity' => $quantity,
                'unit_price' => (float) $product['unit_price'],
            ];
        }

        $this->saveCart($items);
        return redirect()->to('/counter')->with('success', 'Item added to the counter.');
    }

    public function removeFromCart()
    {
        if (! $this->isCounter()) {
            return redirect()->to('/dashboard')->with('error', 'Counter access is only available to counter accounts.');
        }

        $productId = (int) $this->request->getPost('product_id');
        $items = array_values(array_filter(
            $this->cartItems(),
            static fn (array $item): bool => (int) $item['product_id'] !== $productId
        ));
        $this->saveCart($items);

        return redirect()->to('/counter');
    }

    public function clearCart()
    {
        if (! $this->isCounter()) {
            return redirect()->to('/dashboard')->with('error', 'Counter access is only available to counter accounts.');
        }

        (new CounterCartModel())->clearCart((int) auth()->id());

        return redirect()->to('/counter');
    }

    public function checkout()
    {
        if (! $this->isCounter()) {
            return redirect()->to('/dashboard')->with('error', 'Counter access is only available to counter accounts.');
        }

        $items = $this->cartItems();
        if ($items === []) {
            return redirect()->to('/counter')->with('error', 'The counter is empty.');
        }

        $db = Database::connect();
        $db->transStart();

        $ownerId = (int) ($db->table('store_owners')->select('owner_id')->orderBy('owner_id', 'ASC')->get()->getRowArray()['owner_id'] ?? 1);
        $saleId = (new SaleModel())->insert([
            'owner_id' => $ownerId,
            'counter_user_id' => (int) auth()->id(),
            'sale_datetime' => date('Y-m-d H:i:s'),
        ], true);

        $productModel = new ProductModel();
        foreach ($items as $item) {
            $product = $productModel->find((int) $item['product_id']);
            if (! $product || (int) $product['stock_quantity'] < (int) $item['quantity']) {
                $db->transRollback();
                return redirect()->to('/counter')->with('error', 'Insufficient stock for ' . ($product['product_name'] ?? 'a product') . '.');
            }

            $db->table('sale_items')->insert([
                'sale_id' => $saleId,
                'product_id' => (int) $item['product_id'],
                'quantity_sold' => (int) $item['quantity'],
                'unit_price_at_sale' => (float) $item['unit_price'],
            ]);
            $productModel->update((int) $item['product_id'], [
                'stock_quantity' => (int) $product['stock_quantity'] - (int) $item['quantity'],
            ]);
        }

        $db->transComplete();
        if (! $db->transStatus()) {
            return redirect()->to('/counter')->with('error', 'The sale could not be completed.');
        }

        (new CounterCartModel())->clearCart((int) auth()->id());
        return redirect()->to('/counter')->with('success', 'Sale completed successfully.');
    }

    public function cartState()
    {
        if (! $this->isCounter()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Counter access required.']);
        }

        $cart = (new CounterCartModel())->getByCounter((int) auth()->id());
        if ($cart !== null) {
            $cart['items'] = json_decode((string) $cart['items_json'], true) ?: [];
        }

        return $this->response->setJSON([
            'cart' => $cart,
            'empty' => $cart === null,
        ]);
    }

    public function monitor()
    {
        if (! $this->isCounter()) {
            return redirect()->to('/dashboard')->with('error', 'Counter access is only available to counter accounts.');
        }

        return view('pages/counter_monitor');
    }

    private function isCounter(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->inGroup('counter');
    }

    private function cartItems(): array
    {
        $cart = (new CounterCartModel())->getByCounter((int) auth()->id());
        if (! $cart) {
            return [];
        }

        return json_decode((string) $cart['items_json'], true) ?: [];
    }

    private function saveCart(array $items): void
    {
        (new CounterCartModel())->saveCart((int) auth()->id(), $items);
    }

    private function cartTotal(array $items): float
    {
        $total = 0.0;
        foreach ($items as $item) {
            $total += (float) $item['unit_price'] * (int) $item['quantity'];
        }

        return $total;
    }
}
