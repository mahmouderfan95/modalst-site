<?php
namespace App\Repositories\Front;
use App\Models\User;
use App\Models\UserProductWhitelist;
use Illuminate\Database\Eloquent\Collection;

class FavoriteRepository
{
    public function toggleFavorite(User $user, int $productId): bool
    {
        if ($user->favorites()->where('product_id', $productId)->exists()) {
            $user->favorites()->detach($productId);
            return false;
        }

        $user->favorites()->attach($productId);
        return true;
    }
    public function getFavorites(User $user)
    {
        $auth = auth('sanctum')->user();

        return $user->favorites()
            ->withExists([
                'favoredByUsers as is_fav' => function ($q) use ($auth) {
                    if ($auth) {
                        $q->where('user_id', $auth->id);
                    } else {
                        $q->whereRaw('1 = 0');
                    }
                }
            ])
            ->with(['category','vendor','media:id,product_id,media_path','currency'])
            ->get();
    }
    private function getModel() : UserProductWhitelist
    {
        return new UserProductWhitelist();
    }
}
