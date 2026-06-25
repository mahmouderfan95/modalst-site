<?php

namespace App\Http\Resources\Front\Currencies;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CurrencyResource extends JsonResource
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
            'en_name' => $this->en_name,
            'ar_name' => $this->ar_name,
            'iso_code' => $this->iso,
            'status' => $this->status
        ];
    }
}
