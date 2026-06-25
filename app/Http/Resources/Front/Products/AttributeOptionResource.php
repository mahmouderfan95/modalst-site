<?php

namespace App\Http\Resources\Front\Products;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeOptionResource extends JsonResource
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
          'en_name' => $this->en_name,
           'value' => $this->value,
           'status' => $this->status
        ];
    }
}
