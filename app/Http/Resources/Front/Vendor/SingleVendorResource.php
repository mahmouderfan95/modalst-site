<?php

namespace App\Http\Resources\Front\Vendor;

use App\Http\Resources\Front\Categories\CategoryResource;
use App\Http\Resources\Front\Currencies\CurrencyResource;
use App\Http\Resources\Front\Products\AttributeOptionResource;
use App\Http\Resources\Front\Products\MediaResource;
use App\Http\Resources\Front\Products\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SingleVendorResource extends JsonResource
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
            'user_id' => $this->user_id,
            'legal_store_name' => $this->legal_store_name,
            'brand_name' => $this->brand_name,
            'image'      => $this?->user->imageUrl,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'followers_count' => $this->user?->followers_count ?? 0,
            'products_count' => $this->user?->products_count ?? 0,
            'products' => $this->user?->products?->map(function ($product) {
                return ProductResource::make($product);
            }),
            'followers' => $this->user?->followers?->map(function ($follower) {
                return [
                    'id'    => $follower->user_id,
                    'name'  => $follower->user?->full_name,
                    'email' => $follower->user?->email,
                    'image' => $follower->user?->imageUrl ?? null,
                ];
            }),
        ];
    }
}
