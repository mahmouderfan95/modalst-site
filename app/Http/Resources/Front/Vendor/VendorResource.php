<?php

namespace App\Http\Resources\Front\Vendor;

use App\Models\User;
use App\Models\VendorFollower;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorResource extends JsonResource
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
        ];
    }
}
