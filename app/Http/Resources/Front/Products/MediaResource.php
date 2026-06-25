<?php

namespace App\Http\Resources\Front\Products;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
          'id' => $this->id,
          'product_id' => $this->product_id,
          'original_path' => 'https://modalst.b-cdn.net' . $this->original_path,
          'media_path' => 'https://modalst.b-cdn.net' .$this->media_path,
           'media_type' => $this->media_type,
           'file_name' => $this->file_name,
           'file_extension' => $this->file_extension,
           'is_main' => $this->is_main,
           'status' => $this->status
        ];
    }
}
