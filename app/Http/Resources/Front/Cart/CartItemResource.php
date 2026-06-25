<?php

namespace App\Http\Resources\Front\Cart;

use App\Http\Resources\Front\AttributeOptionResource;
use App\Http\Resources\Front\Products\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
          'id' => $this->id,
          'cart_id' => $this->cart_id,
          'quantity' => $this->quantity,
          'product' => ProductResource::make($this->product),
          'attributeOptions' => AttributeOptionResource::collection($this->attributeOptions),
        ];
    }
}
