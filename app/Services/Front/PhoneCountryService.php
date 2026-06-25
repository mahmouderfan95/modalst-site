<?php
namespace App\Services\Front;
use App\Repositories\Front\PhoneCountryRepository;
use App\Traits\ApiResponseAble;

class PhoneCountryService
{
    use ApiResponseAble;
    public function __construct(public PhoneCountryRepository $phoneCountryRepository){}
    public function index()
    {
        $codes = $this->phoneCountryRepository->getCodes();
        if($codes->count() > 0)
            return $this->ApiSuccessResponse($codes,'codes list');
        return $this->listResponse([]);
    }
}
