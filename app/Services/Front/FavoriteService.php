<?php
namespace App\Services\Front;
use App\Http\Resources\Front\Products\ProductResource;
use App\Repositories\Front\FavoriteRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class FavoriteService
{
    use ApiResponseAble;
    public function __construct(public FavoriteRepository $repository){}
    public function toggle(int $productId): JsonResponse
    {
        try{
            $user = auth('sanctum')->user();
            $added = $this->repository->toggleFavorite($user, $productId);
            return $this->ApiSuccessResponse($added,$added ? 'Added to favorites' : 'Removed from favorites');
        }catch (\Exception $exception){
            Log::error('toggle fav error' . $exception->getMessage(),[
                'userId' => auth('sanctum')->id() ?? null,
                'productId' => $productId,
            ]);
            return $this->ApiErrorResponse([], trans('general.something_went_wrong'));
        }
    }
    public function list(): JsonResponse
    {
        try{
            $user = auth()->user();
            $favorites = $this->repository->getFavorites($user);
            return $this->ApiSuccessResponse(ProductResource::collection($favorites),'favorites list');
        }catch (\Exception $exception){
            Log::error('list favorite error' . $exception->getMessage(),[
                'userId' => auth('userApi')->id() ?? null,
            ]);
            return $this->ApiErrorResponse([], trans('general.something_went_wrong'));
        }
    }
}
