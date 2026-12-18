<?php

namespace App\Services;

use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    /**
     * @param  array{foodcourt_id: int|string, customer_name: string, table_number: string, phone_number: string, cart: string}  $data
     */
    public function placeOrder(array $data): Order
    {
        $foodcourt = Foodcourt::findOrFail($data['foodcourt_id']);

        if (! $foodcourt->is_active) {
            throw ValidationException::withMessages(['foodcourt' => 'Food court sedang tidak aktif.']);
        }

        $tableNumber = (string) $data['table_number'];

        if ($foodcourt->total_tables > 0 && ctype_digit($tableNumber)) {
            $numericTable = (int) $tableNumber;

            if ($numericTable < 1 || $numericTable > $foodcourt->total_tables) {
                throw ValidationException::withMessages(['table_number' => 'Nomor meja tidak tersedia.']);
            }
        }

        $cart = json_decode($data['cart'], true);

        if (empty($cart)) {
            throw ValidationException::withMessages(['cart' => 'Cart is empty']);
        }

        foreach ($cart as $item) {
            if ((int) ($item['quantity'] ?? 0) < 1) {
                throw ValidationException::withMessages(['cart' => 'Jumlah menu tidak valid.']);
            }
        }

        return DB::transaction(function () use ($data, $cart) {
            $menuItems = MenuItem::with('merchant:id,foodcourt_id,name,is_active')
                ->whereIn('id', array_column($cart, 'id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $unavailableItems = [];
            $inactiveMerchants = [];
            $foreignFoodcourt = false;

            foreach ($cart as $item) {
                $menuItem = $menuItems->get($item['id'] ?? null);

                if (! $menuItem || ! $menuItem->is_available) {
                    $unavailableItems[] = $item['name'] ?? 'Menu';
                } elseif ((int) $menuItem->merchant?->foodcourt_id !== (int) $data['foodcourt_id']) {
                    $foreignFoodcourt = true;
                } elseif (! $menuItem->merchant->is_active) {
                    $inactiveMerchants[$menuItem->merchant->id] = $menuItem->merchant->name;
                }
            }

            if ($foreignFoodcourt) {
                throw ValidationException::withMessages(['cart' => 'Terdapat menu yang bukan dari food court ini.']);
            }

            if (! empty($inactiveMerchants)) {
                throw ValidationException::withMessages([
                    'cart' => 'Merchant berikut sedang tidak aktif: '.implode(', ', $inactiveMerchants).'.',
                ]);
            }

            if (! empty($unavailableItems)) {
                throw ValidationException::withMessages([
                    'cart' => 'Menu berikut sudah habis: '.implode(', ', $unavailableItems).'. Hapus dari keranjang lalu checkout lagi.',
                ]);
            }

            $totalAmount = 0;

            $order = Order::create([
                'foodcourt_id' => $data['foodcourt_id'],
                'customer_name' => $data['customer_name'],
                'table_number' => $data['table_number'],
                'phone_number' => $data['phone_number'],
                'total_amount' => 0,
                'payment_status' => 'pending',
                'order_status' => 'pending',
            ]);

            foreach ($cart as $item) {
                $menuItem = $menuItems->get($item['id']);
                $quantity = (int) $item['quantity'];
                $subtotal = $menuItem->price * $quantity;
                $totalAmount += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'merchant_id' => $menuItem->merchant_id,
                    'menu_item_id' => $menuItem->id,
                    'menu_name' => $menuItem->name,
                    'price' => $menuItem->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'status' => 'pending',
                ]);

                $menuItem->incrementOrderCount();
            }

            $order->update(['total_amount' => $totalAmount]);

            return $order;
        });
    }
}
