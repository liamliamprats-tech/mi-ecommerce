<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->where('active', true);

        if ($request->has('category')) {
            $query->where('category_id', $request->get('category'));
        }

        if ($request->has('q')) {
            $q = $request->get('q');
            $query->where('name', 'ilike', "%{$q}%");
        }

        $products = $query->paginate(12);

        return response()->json(['success' => true, 'data' => ProductResource::collection($products), 'meta' => [
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
            'per_page' => $products->perPage(),
            'total' => $products->total(),
        ]]);
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->where('active', true)->firstOrFail();

        return response()->json(['success' => true, 'data' => new ProductResource($product)]);
    }
}
