<?php
namespace App\Services\Front;
use App\Http\Resources\Front\Products\ProductCollection;
use App\Http\Resources\Front\Products\ProductResource;
use App\Http\Resources\Front\Slider\HighlightSlider;
use App\Http\Resources\Front\Slider\SliderAdsResource;
use App\Http\Resources\Front\Vendor\VendorResource;
use App\Repositories\Front\HomePageRepository;
use App\Repositories\Front\ProductRepository;
use App\Repositories\Front\SliderRepository;
use App\Repositories\Front\VendorRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Support\Facades\Log;
use function PHPUnit\Framework\isEmpty;

class HomePageService
{
    use ApiResponseAble;
    public function __construct(
        public HomePageRepository $homePageRepository,
        public SliderRepository $sliderRepository,
        public VendorRepository $vendorRepository,
        public ProductRepository $productRepository,
    ){}
    public function index()
    {
        try{
            $data = [];
            $data['slider_highlight_section'] = HighlightSlider::collection($this->sliderRepository->getSliderHighlightSection());
            $data['vendors'] = VendorResource::collection($this->vendorRepository->getVendors());
            $data['slider_ads'] = SliderAdsResource::collection($this->sliderRepository->getSliderAds());
            $data['top_products'] = ProductCollection::make($this->productRepository->getTopProducts());
            $data['latest_products'] = ProductResource::collection($this->productRepository->getLatestProducts());
            if(isEmpty($data))
                return $this->ApiSuccessResponse($data,'homepage api');
            return $this->listResponse([]);
        }catch (\Exception $exception)
        {
            Log::error('error of get homepage api' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
}
