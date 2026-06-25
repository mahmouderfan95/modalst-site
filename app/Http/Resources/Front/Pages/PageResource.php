<?php

namespace App\Http\Resources\Front\Pages;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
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
            'key' => $this->key,
            'ar_name' => $this->ar_name,
            'en_name' => $this->en_name,
            'ar_value' => $this->ar_value,
            'en_value' => $this->en_value,
            'status' => $this->status,
        ];
    }
}
