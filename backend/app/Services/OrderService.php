<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    /**
     * Create an order from a cart. Returns the created Order and Payment records.
     *
     * @param Cart $cart
     * @param array $payload
     * @return array ['order' => Order, 'payment' => Payment]
     * @throws \Exception
     */
    public function createFromCart(Cart $cart, array $payload): array
    {
        return DB::transaction(function () use ($cart, $payload) {
            $cart->load('items.product');

            if ($cart->items->isEmpty()) {
                throw new \Exception('El carrito está vacío');
            }

            // Recalculate totals server-side
            $subtotal = 0;
            foreach ($cart->items as $item) {
                $subtotal += bcmul((string)$item->unit_price, (string)$item->quantity, 2);
            }

            $shipping = isset($payload['shipping']) ? (float)$payload['shipping'] : 0;
            $taxes = isset($payload['taxes']) ? (float)$payload['taxes'] : 0;
            $discount = isset($payload['discount']) ? (float)$payload['discount'] : 0;

            $total = (float) bcadd((string)$subtotal, (string)$shipping, 2);
            $total = (float) bcadd((string)$total, (string)$taxes, 2);
            $total = (float) bcsub((string)$total, (string)$discount, 2);

            // Lock product rows to prevent race conditions
            foreach ($cart->items as $item) {
                $product = $item->product()->lockForUpdate()->first();
                if (!$product) {
                    throw new \Exception('Producto no encontrado: ' . $item->product_name);
                }

                if ($product->stock < $item->quantity) {
                    throw new \Exception('Stock insuficiente para ' . $item->product_name);
                }
            }

            // Decrement stock after validation
            foreach ($cart->items as $item) {
                $product = $item->product()->lockForUpdate()->first();
                $product->stock = max(0, $product->stock - $item->quantity);
                $product->save();
            }

            // Create order
            $order = Order::create([
                'order_number' => 'MS-' . strtoupper(Str::random(8)),
                'user_id' => $cart->user_id,
                'status' => 'pending',
                'payment_status' => 'payment_pending',
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'discount' => $discount,
                'taxes' => $taxes,
                'total' => $total,
                'billing_address' => $payload['billing_address'] ?? null,
                'shipping_address' => $payload['shipping_address'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'unit_price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'subtotal' => bcmul((string)$item->unit_price, (string)$item->quantity, 2),
                ]);
            }

            // Create payment record (initiated)
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_gateway' => $payload['payment_method'] ?? 'manual',
                'gateway_payment_id' => $payload['gateway_payment_id'] ?? null,
                'amount' => $total,
                'currency' => $payload['currency'] ?? 'USD',
                'status' => 'initiated',
                'metadata' => $payload['metadata'] ?? null,
            ]);

            return ['order' => $order, 'payment' => $payment];
        });
    }
}
