<?php

namespace App\Http\Resources\Front\Slider;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SliderAdsResource extends JsonResource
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
          'ar_title' => $this->ar_title,
          'en_title' => $this->en_title,
            'ar_subtitle' => $this->ar_subtitle,
            'en_subtitle' => $this->en_subtitle,
            'ar_button_text' => $this->ar_button_text,
            'en_button_text' => $this->en_button_text,
            'media_path' => 'https://modalst.b-cdn.net' . $this->media_path,
            'status' => $this->status
        ];
    }
}
