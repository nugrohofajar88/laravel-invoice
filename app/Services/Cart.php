<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class Cart
{
    protected $sessionKey = 'cart';

    public function contents()
    {
        return Session::get($this->sessionKey, []);
    }

    public function add($id, $name, $price, $qty = 1)
    {
        $cart = $this->contents();

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'id'    => $id,
                'name'  => $name,
                'price' => $price,
                'qty'   => $qty,
            ];
        }

        Session::put($this->sessionKey, $cart);
    }

    public function update($data)
    {
        $cart = $this->contents();

        // Kalau input array multi-row (beberapa item sekaligus)
        if (isset($data[0]) && is_array($data[0])) {
            foreach ($data as $item) {
                $this->updateItem($cart, $item);
            }
        } else {
            // Single item
            $this->updateItem($cart, $data);
        }

        Session::put($this->sessionKey, $cart);
    }

    /**
     * Helper untuk update item tunggal
     */
    protected function updateItem(&$cart, $item)
    {
        $id = $item['rowid'] ?? null;

        if ($id && isset($cart[$id])) {
            // Kalau qty = 0 → hapus item
            if (isset($item['qty']) && $item['qty'] == 0) {
                unset($cart[$id]);
                return;
            }

            // Update field standar
            if (isset($item['qty']))    $cart[$id]['qty'] = $item['qty'];
            if (isset($item['price']))  $cart[$id]['price'] = $item['price'];

            // Tambahin field custom kalau ada (minute, discount, dll)
            foreach ($item as $key => $val) {
                if (!in_array($key, ['rowid', 'qty', 'price'])) {
                    $cart[$id][$key] = $val;
                }
            }
        }
    }

    public function remove($id)
    {
        $cart = $this->contents();

        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put($this->sessionKey, $cart);
        }
    }

    public function clear()
    {
        Session::forget($this->sessionKey);
    }

    public function destroy()
    {
        return $this->clear();
    }

    public function totalItems()
    {
        return collect($this->contents())->sum('qty');
    }

    public function totalPrice()
    {
        return collect($this->contents())->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });
    }
}
