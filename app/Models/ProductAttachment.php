<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductAttachment extends Model
{
    use HasFactory;
    protected $table = 'product_attachments';
    protected $fillable = [
      'product_id',
      'original_path',
      'media_path',
      'file_name',
      'media_type',
      'file_extension',
      'is_main',
      'status',
      'created_at',
      'updated_at'
    ];
    public function product() : BelongsTo
    {
        return $this->belongsTo(Product::class,'product_id');
    }
}
