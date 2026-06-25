<?php
namespace App\Services\Front;
use App\Http\Resources\Front\Currencies\CurrencyResource;
use App\Repositories\Front\CurrencyRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    use ApiResponseAble;
    public function __construct(public CurrencyRepository $currencyRepository){}
    public function index() : JsonResponse
    {
        try{
            $currencies = $this->currencyRepository->getAllCurrencies();
            if($currencies->count() > 0)
                return $this->ApiSuccessResponse(CurrencyResource::collection($currencies),'currencies');
            return $this->listResponse([]);
        }catch (\Exception $exception){
            Log::error('error of get currencies' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong');
        }
    }
}
