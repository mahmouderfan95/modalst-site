<?php
namespace App\Services\Front;
use App\Http\Resources\Front\Products\ProductResource;
use App\Repositories\Front\ProductRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Support\Facades\Log;

class ProductService
{
    use ApiResponseAble;
    public function __construct(public ProductRepository $productRepository){}
    public function show($id)
    {
        try{
            $product = $this->productRepository->getProductDetails($id);
            if(!$product)
                return $this->ApiErrorResponse([],'Product not found');
            return $this->ApiSuccessResponse(ProductResource::make($product));
        }catch (\Exception $exception)
        {
            Log::error('error of show details product' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong');
        }
    }
}
