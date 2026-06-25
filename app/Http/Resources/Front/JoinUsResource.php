<?php

namespace App\Http\Resources\Front;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JoinUsResource extends JsonResource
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
          'full_name' => $this->full_name,
          'email' => $this->email,
          'phone_code' => $this->phone_code,
          'mobile' => $this->mobile,
          'country' => $this->country,
          'details' => $this->details,
          'instagram' => $this->instagram,
          'status' => $this->status
        ];
    }
}
