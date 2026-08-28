<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function checkout(CheckoutRequest $request)
    {
        $data = $request->validated();

        // Get cart by token or user
        $cartToken = $data['cart_token'] ?? null;
        $cart = null;
        if ($request->user()) {
            $cart = Cart::where('user_id', $request->user()->id)->firstOrFail();
        } elseif ($cartToken) {
            $cart = Cart::where('token', $cartToken)->firstOrFail();
        } else {
            return response()->json(['success' => false, 'message' => 'Carrito no encontrado'], 422);
        }

        try {
            $result = $this->orderService->createFromCart($cart, $data);
            return response()->json(['success' => true, 'message' => 'Pedido creado', 'data' => $result]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
