<?php
namespace App\Services\Front;
use App\Http\Resources\Front\Products\ProductCollection;
use App\Models\Product;
use App\Repositories\Front\ProductRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class SearchService
{
    use ApiResponseAble;
    public function search($request) :JsonResponse
    {
        try{
            $query = Product::query()
            ->with('vendor.vendor','category','currency','media','attributeOptions');
            $query->when($request->min_price, fn($q) =>
                $q->where('price', '>=', $request->min_price)
            );

            $query->when($request->max_price, fn($q) =>
                $q->where('price', '<=', $request->max_price)
            );

            $query->when($request->category_ids, function ($q) use ($request) {
                $categoryIds = array_filter((array) $request->category_ids);
                if (!empty($categoryIds)) {
                    $q->whereIn('sub_category_id', $categoryIds);
                }
            });

            $query->when($request->vendor_ids, function ($q) use ($request) {
                $vendorIds = array_filter((array) $request->vendor_ids);
                if (!empty($vendorIds)) {
                    $q->whereIn('vendor_id', $vendorIds);
                }
            });

            $query->when($request->color_ids, function ($q) use ($request) {
                $colorIds = array_filter((array) $request->color_ids);
                if(!empty($colorIds)) {
                    $q->whereHas('attributeOptions', function ($subQ) use ($request) {
                        $subQ->whereIn('attribute_options.id', (array) $request->color_ids)
                            ->whereHas('attribute', fn($attrQ) => $attrQ->where('type', 'color'));
                    });
                }
            });
            $query->when($request->size_ids, function ($q) use ($request) {
                $sizeIds = array_filter((array) $request->size_ids);
                if(!empty($sizeIds)) {
                    $q->whereHas('attributeOptions', function ($subQ) use ($request) {
                        $subQ->whereIn('attribute_options.id', (array) $request->size_ids)
                            ->whereHas('attribute', fn($attrQ) => $attrQ->where('type', 'select'));
                    });
                }
            });

            $products = $query->with(['category','vendor','currency','media','attributeOptions.attribute'])->paginate(10);
            return $this->ApiSuccessResponse(ProductCollection::make($products),'products retrieved successfully');
        }catch (\Exception $exception){
            Log::error('error for search product' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
}
