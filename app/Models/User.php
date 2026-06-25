<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'users';
    protected $fillable = [
        'role_id',
        'currency_id',
        'country_id',
        'phone_code_id',
        'full_name',
        'email',
        'email_verified',
        'profile_image',
        'password',
        'is_admin',
        'interest_type',
        'mobile',
        'mobile_verified',
        'main_language',
        'status',
        'time_zone',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function vendor() : HasOne
    {
        return $this->hasOne(VendorDetail::class, 'user_id');
    }
    public function userDetails() : HasOne
    {
        return $this->hasOne(UserDetail::class, 'user_id');
    }
    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'user_product_whitelists',
            'user_id',
            'product_id'
        )->withTimestamps();
    }
    public function products() : HasMany
    {
        return $this->hasMany(Product::class, 'vendor_id');
    }
    public function followers() : HasMany
    {
        return $this->hasMany(VendorFollower::class, 'vendor_id','id');
    }
    public function following() : HasMany
    {
        return $this->hasMany(VendorFollower::class, 'user_id','id');
    }
    public function getImageUrlAttribute() : string
    {
        return $this->profile_image == null ? asset('images/default_image.jpg') : 'https://modalst.b-cdn.net' . $this->profile_image;
    }
}
