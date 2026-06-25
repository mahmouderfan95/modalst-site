<?php

namespace App\Http\Resources\Front\Slider;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HighlightSlider extends JsonResource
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
            'media_path' => 'https://modalst.b-cdn.net' . $this->media_path,
            'status' => $this->status
        ];
    }
}
