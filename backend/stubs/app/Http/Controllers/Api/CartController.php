<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartAddItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    protected function getOrCreateCart(Request $request)
    {
        $token = $request->cookie('cart_token') ?? $request->header('X-Cart-Token') ?? $request->get('cart_token');

        if ($request->user()) {
            $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
            return $cart;
        }

        if ($token) {
            $cart = Cart::where('token', $token)->first();
            if ($cart) return $cart;
        }

        $cart = Cart::create(['id' => (string) Str::uuid(), 'token' => Str::random(40)]);
        return $cart;
    }

    public function show(Request $request)
    {
        $cart = $this->getOrCreateCart($request);
        $cart->load('items');

        return response()->json(['success' => true, 'data' => new CartResource($cart)]);
    }

    public function addItem(CartAddItemRequest $request)
    {
        $cart = $this->getOrCreateCart($request);

        $data = $request->validated();

        $product = Product::findOrFail($data['product_id']);

        if ($product->stock < $data['quantity']) {
            return response()->json(['success' => false, 'message' => 'Stock insuficiente'], 422);
        }

        $item = CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->price,
            'quantity' => $data['quantity'],
            'options' => $data['options'] ?? null,
        ]);

        return response()->json(['success' => true, 'message' => 'Producto agregado al carrito', 'data' => new CartResource($cart->load('items'))], 201);
    }

    public function updateItem(Request $request, $id)
    {
        $cart = $this->getOrCreateCart($request);
        $item = CartItem::where('cart_id', $cart->id)->where('id', $id)->firstOrFail();

        $quantity = (int) $request->get('quantity', $item->quantity);

        if ($item->product && $item->product->stock < $quantity) {
            return response()->json(['success' => false, 'message' => 'Stock insuficiente'], 422);
        }

        $item->quantity = $quantity;
        $item->save();

        return response()->json(['success' => true, 'message' => 'Carrito actualizado', 'data' => new CartResource($cart->load('items'))]);
    }

    public function removeItem(Request $request, $id)
    {
        $cart = $this->getOrCreateCart($request);
        $item = CartItem::where('cart_id', $cart->id)->where('id', $id)->firstOrFail();
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Producto eliminado', 'data' => new CartResource($cart->load('items'))]);
    }
}
