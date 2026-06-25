<?php
namespace App\Services\Front;
use App\Enums\StatusEnum;
use App\Models\User;
use App\Repositories\Front\VendorFollowRepository;
use App\Repositories\Front\VendorRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Support\Facades\Log;

class VendorFollowService
{
    use ApiResponseAble;
    public function __construct(public VendorFollowRepository $vendorFollowRepository,public VendorRepository $vendorRepository){}
    public function toggleFollow($vendorId)
    {
//        try{
            $userId = auth('sanctum')->id();
            $checkVendor = $this->vendorRepository->checkVendor($vendorId);
            if(!$checkVendor)
                return $this->ApiErrorResponse([],'التاجر غير موجود',422);
            $follow = $this->vendorFollowRepository->getFollow($userId, $vendorId);
            if ($follow) {
                $follow->delete();
                return $this->ApiSuccessResponse([],'تم الغاء المتابعه');
            }
            #create new follow
            $this->vendorFollowRepository->createFollow($userId, $vendorId);
            return $this->ApiSuccessResponse([],'تمت المتابعه بنجاح');
//        }catch (\Exception $exception){
//            Log::error('error for follow vendor' . $exception->getMessage());
//            return $this->ApiErrorResponse([],'something went wrong',500);
//        }
    }
}
