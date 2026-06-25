<?php
namespace App\Services\Front;
use App\Http\Requests\Front\JoinUsRequest;
use App\Http\Resources\Front\JoinUsResource;
use App\Repositories\Front\JoinUsRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class JoinUsService
{
    use ApiResponseAble;
    public function __construct(public JoinUsRepository $joinUsRepository){}
    public function store($request) : JsonResponse
    {
        try{
            $joinUs = $this->joinUsRepository->create($request);
            if($joinUs)
                return $this->ApiSuccessResponse(JoinUsResource::make($joinUs),'JoinUs created successfully.');
            return $this->ApiErrorResponse([],'failed to create JoinUs',400);
        }catch (\Exception $exception){
            Log::error('error when store join us' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong');
        }
    }
}
