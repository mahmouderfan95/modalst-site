<?php
namespace App\Services\Front;
use App\Http\Resources\Front\Categories\CategoryResource;
use App\Http\Resources\Front\Products\ProductCollection;
use App\Http\Resources\Front\Products\ProductResource;
use App\Models\Product;
use App\Repositories\Front\CategoryRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class CategoryService
{
    use ApiResponseAble;
    public function __construct(public CategoryRepository $categoryRepository){}
    public function index()
    {
        try{
            $categories = $this->categoryRepository->getCategories();
            if(!$categories)
                return $this->listResponse([]);
            return $this->ApiSuccessResponse(CategoryResource::collection($categories),'category list');
        }catch (\Exception $exception)
        {
            Log::error('error of get Categories' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
    public function show($id) : JsonResponse
    {
        try{
            $products = Product::query()->where('sub_category_id', $id)
                ->with(['category','subCategory','vendor.vendor','media','currency','attributeOptions'])
                ->orderByDesc('id')
                ->paginate(8);
            if(!$products)
                return $this->listResponse([]);
            return $this->ApiSuccessResponse(ProductCollection::make($products),'product list');
        }catch (\Exception $exception)
        {
            Log::error('error of get Category' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
}
