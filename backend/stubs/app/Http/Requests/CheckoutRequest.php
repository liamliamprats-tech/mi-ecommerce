<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cart_token' => 'nullable|string',
            'billing_address' => 'required|array',
            'shipping_address' => 'required|array',
            'payment_method' => 'required|string',
            'currency' => 'sometimes|string',
            'shipping' => 'sometimes|numeric|min:0',
            'taxes' => 'sometimes|numeric|min:0',
            'discount' => 'sometimes|numeric|min:0',
        ];
    }
}
