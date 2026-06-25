<?php

namespace App\Http\Resources\Front;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'full_name'     => $this->full_name,
            'email'         => $this->email,
            'phone'         => $this->mobile,
            'date_of_birth' => optional($this->userDetails)->date_of_birth,
            'gender'        => optional($this->userDetails)->interest_type,
            'created_at'    => $this->created_at->toDateTimeString(),
        ];
    }
}
