<?php

namespace App\Http\Resources\Front\Products;

use App\Http\Resources\Front\Categories\CategoryResource;
use App\Http\Resources\Front\Currencies\CurrencyResource;
use App\Http\Resources\Front\Vendor\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'ar_name' => $this->ar_name,
            'en_name' => $this->ar_name,
            'category_id' => $this->sub_category_id,
            'vendor_id' => $this->vendor_id,
            'price' => $this->price,
            'converted_price' => $this->converted_price,
            'price_after_discount' => $this->converted_price_after_discount,
            'discount_rate' => 10,
            'currency_id' => $this->currency_id,
            'is_fav' => (bool) ($this->is_fav ?? false),
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'vendor' => UserResource::make($this->whenLoaded('vendor')),
            'currency' => CurrencyResource::make($this->whenLoaded('currency')),
            'media' => MediaResource::collection($this->whenLoaded('media')),
            'attribute_options' => AttributeOptionResource::collection($this->whenLoaded('attributeOptions')),
            'similar_products' => ProductCollection::make(
                $this->when(isset($this->similar_products), $this->similar_products)
            ),
        ];
    }
}
