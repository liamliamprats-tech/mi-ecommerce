<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CategoryUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->role ?? '') === 'admin';
    }

    public function rules(): array
    {
        $id = $this->route('category');
        return [
            'name' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|max:255|unique:categories,slug,' . $id,
            'description' => 'nullable|string',
            'active' => 'sometimes|boolean',
        ];
    }
}
