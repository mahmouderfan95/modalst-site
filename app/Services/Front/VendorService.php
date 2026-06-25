<?php
namespace App\Services\Front;

use App\Enums\StatusEnum;
use App\Http\Resources\Front\Products\ProductCollection;
use App\Http\Resources\Front\Vendor\SingleVendorResource;
use App\Http\Resources\Front\Vendor\VendorCollection;
use App\Http\Resources\Front\Vendor\VendorResource;
use App\Models\Product;
use App\Models\VendorDetail;
use App\Models\VendorFollower;
use App\Repositories\Front\VendorFollowRepository;
use App\Repositories\Front\VendorRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class VendorService
{
    use ApiResponseAble;
    public function __construct(public VendorRepository $vendorRepository){}
    public function index($request)
    {
        try{
            $vendors = $this->vendorRepository->getVendorsWithPaginate($request);
            $isPaginate = $request->is_paginate ? VendorCollection::make($vendors) : VendorResource::collection($vendors);

            if(!$vendors)
                return $this->listResponse([]);
            return $this->ApiSuccessResponse($isPaginate,'vendor list');
        }catch (\Exception $exception){
            Log::error('get vendors' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
    public function searchVendors($request)
    {
        try{
            $user = auth('sanctum')->user();
            $vendorIds = VendorFollower::where('user_id', $user->id)
            ->pluck('vendor_id');
            $vendor = $request->input('name');
            $vendors = VendorDetail::with(['user' => function ($q) {
                $q->withCount(['products', 'followers']);
            }])
                ->whereIn('user_id', $vendorIds)
                ->when($vendor, function ($q, $vendor) {
                    $q->where(function ($query) use ($vendor) {
                        $query->where('brand_name', 'like', '%' . $vendor . '%')
                            ->orWhere('legal_store_name', 'like', '%' . $vendor . '%');
                    });
                })
                ->orderByDesc('id')
                ->paginate(8);
            if(!$vendors)
                return $this->listResponse([]);
            return $this->ApiSuccessResponse(VendorCollection ::make($vendors),'vendor list');
        }catch (\Exception $exception)
        {
            Log::error('search vendor' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
    public function followings($request)
    {
        try{
            $userId = auth('sanctum')->id();
            $followings = $this->vendorRepository->getUserFollowing($userId);
            if(!$followings)
                return $this->listResponse([]);
            return $this->ApiSuccessResponse(VendorCollection::make($followings),'vendor followings');
        }catch (\Exception $exception){
            Log::error('get followings' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
    public function profile($id) : JsonResponse
    {
        try{
            $vendor = $this->vendorRepository->getVendorById($id);
            if($vendor){
                return $this->ApiSuccessResponse(SingleVendorResource::make($vendor));
            }
            return $this->notFoundResponse();
        }catch(\Exception $ex)
        {
            Log::error('get followings' . $ex->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
    public function searchProducts($id, $request)
    {
        try{
            $query = Product::query()
                ->with('vendor.vendor','category','currency','media','attributeOptions')
                ->where('status',StatusEnum::ACTIVE)
                ->where('vendor_id', $id);
            $query->when($request->min_price, fn($q) =>
                $q->where('price', '>=', $request->min_price)
            );

            $query->when($request->max_price, fn($q) =>
                $q->where('price', '<=', $request->max_price)
            );

            $query->when($request->category_ids, function ($q) use ($request) {
                $categoryIds = array_filter((array) $request->category_ids);
                if (!empty($categoryIds)) {
                    $q->whereIn('category_id', $categoryIds);
                }
            });

            $query->when($request->color_ids, function ($q) use ($request) {
                $colorIds = array_filter((array) $request->color_ids);
                if (!empty($colorIds)) {
                    $q->whereHas('attributeOptions', function ($subQ) use ($colorIds) {
                        $subQ->whereIn('attribute_options.id', $colorIds)
                            ->whereHas('attribute', fn($attrQ) => $attrQ->where('type', 'color'));
                    });
                }
            });

            $query->when($request->size_ids, function ($q) use ($request) {
                $sizeIds = array_filter((array) $request->size_ids);
                if (!empty($sizeIds)) {
                    $q->whereHas('attributeOptions', function ($subQ) use ($sizeIds) {
                        $subQ->whereIn('attribute_options.id', $sizeIds)
                            ->whereHas('attribute', fn($attrQ) => $attrQ->where('type', 'select'));
                    });
                }
            });
            $query->with(['category','vendor','currency','media','attributeOptions.attribute']);
            if ($request->filled('sort_by')) {
                switch ($request->sort_by) {
                    case 'new_item':
                        $query->orderBy('created_at', 'desc');
                        break;

                    case 'price_low_high':
                        $query->orderBy('price', 'asc');
                        break;

                    case 'price_high_low':
                        $query->orderBy('price', 'desc');
                        break;
                }
            }
            $products = $query->paginate(10);
            return $this->ApiSuccessResponse(ProductCollection::make($products),'vendor products fetched');
        }catch (\Exception $exception){
            Log::error('error for search products' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
}
