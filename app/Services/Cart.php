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

    public function add($items)
    {
        $cart = $this->contents();
        $result = [];

        // cek apakah sudah ada item JASA (type == 2) di cart
        $hasJasa = false;
        foreach ($cart as $c) {
            if (($c['options']['type'] ?? null) == 2) {
                $hasJasa = true;
                break;
            }
        }

        foreach ((array) $items as $item) {
            $id   = $item['id'];
            $name = $item['name'];
            $type = $item['options']['type'] ?? null;

            // kalau cart sudah ada JASA dan item baru juga JASA (id beda) → tolak
            if ($hasJasa && $type == 2 && !isset($cart[$id])) {
                $result[$name] = 'only_one_jasa_allowed';
                continue;
            }

            if (isset($cart[$id])) {
                if ($type == 1) {
                    if (($cart[$id]['qty'] + $item['qty']) <= $cart[$id]['qty_left']) {
                        $cart[$id]['qty'] += $item['qty'];
                        $result[$name] = 'added';
                    } else {
                        $result[$name] = 'max_stock_reached';
                    }
                } else {
                    $cart[$id]['qty'] += $item['qty'];
                    $result[$name] = 'added';
                }
            } else {
                $cart[$id] = $item;
                $result[$name] = 'new_item';
            }

            // kalau item baru yang berhasil ditambah adalah JASA → update flag
            if ($type == 2) {
                $hasJasa = true;
            }
        }
        
        Session::put($this->sessionKey, $cart);

        return $result; // array hasil per item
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
        $id = $item['id'] ?? null;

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
                if (!in_array($key, ['id', 'qty', 'price'])) {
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

    public function get($id)
    {
        return $this->contents()[$id] ?? null;
    }

    public function count()
    {
        return count($this->contents());
    }

}
