<?php
namespace App\Services\Front;
use App\Http\Resources\Front\AttributeOptionResource;
use App\Models\AttributeOption;
use App\Traits\ApiResponseAble;
use Illuminate\Support\Facades\Log;

class AttributeOptionService
{
    use ApiResponseAble;
    public function getColors()
    {
        try{
            $colors = AttributeOption::query()
                ->whereRelation('attribute','type','color')
                ->get();
            if($colors->count() > 0)
                return $this->ApiSuccessResponse(AttributeOptionResource::collection($colors),'colors get successfully');
        }catch (\Exception $exception){
            Log::error('error of get colors' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
    public function getSizes()
    {
        try{
            $sizes = AttributeOption::query()
                ->whereRelation('attribute', function ($query) {
                    $query->where('type', 'select')
                        ->where('id', 3);
                })
                ->get();
            if($sizes->count() > 0)
                return $this->ApiSuccessResponse(AttributeOptionResource::collection($sizes),'sizes get successfully');
        }catch (\Exception $exception){
            Log::error('error of get sizes' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
    public function dressSizes()
    {
        try{
            $dressSizes = AttributeOption::query()
                ->whereRelation('attribute', function ($query) {
                    $query->where('type', 'select')
                        ->where('id', 1);
                })
                ->get();
            if($dressSizes->count() > 0)
                return $this->ApiSuccessResponse(AttributeOptionResource::collection($dressSizes),'dress sizes get successfully');
        }catch (\Exception $exception){
            Log::error('error of get dress sizes' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
}
