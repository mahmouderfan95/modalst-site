<?php

namespace App\Http\Resources\Front\Cart;

use App\Http\Resources\Front\AuthResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Front\Cart\CartItemResource;
use App\Http\Resources\Front\Vendor\UserResource;
class CartResource extends JsonResource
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
          'total' => $this->total,
          'status' => $this->status,
          'user' => AuthResource::make($this->whenLoaded('user')),
          'vendor' => UserResource::make($this->whenLoaded('vendor')),
          'items' => CartItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
