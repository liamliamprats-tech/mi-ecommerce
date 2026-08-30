<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Models\Category;

class CategoryAdminController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return response()->json(['success' => true, 'data' => $categories]);
    }

    public function store(CategoryStoreRequest $request)
    {
        $category = Category::create($request->validated());
        return response()->json(['success' => true, 'message' => 'Categoría creada', 'data' => $category], 201);
    }

    public function update(CategoryUpdateRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->validated());
        return response()->json(['success' => true, 'message' => 'Categoría actualizada', 'data' => $category]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->active = false;
        $category->save();
        return response()->json(['success' => true, 'message' => 'Categoría desactivada']);
    }
}
