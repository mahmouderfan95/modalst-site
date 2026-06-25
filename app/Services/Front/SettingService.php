<?php
namespace App\Services\Front;
use App\Http\Resources\Front\SettingResource;
use App\Repositories\Front\SettingRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class SettingService
{
    use ApiResponseAble;
    public function __construct(public SettingRepository $settingRepository){}
    public function index() : JsonResponse
    {
        try{
            $settings = $this->settingRepository->getSettings();
            if($settings)
                return $this->ApiSuccessResponse(SettingResource::make($settings),'settings list');
            return $this->notFoundResponse();
        }catch (\Exception $exception){
            Log::error('get general setting error' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong');
        }
    }
}
