<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'token' => $this->token,
            'items' => \App\Http\Resources\CartItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
