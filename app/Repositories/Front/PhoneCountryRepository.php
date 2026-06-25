<?php
namespace App\Repositories\Front;
use App\Enums\StatusEnum;
use App\Models\CountryPhoneCode;

class PhoneCountryRepository
{
    public function getCodes()
    {
        return $this->getModel()::query()
            ->with('country:id,en_name,ar_name')
            ->select('id','code','country_id','status')
            ->where('status',StatusEnum::ACTIVE)
            ->orderByDesc('id')
            ->latest()
            ->get();
    }
    private function getModel() : CountryPhoneCode
    {
        return new CountryPhoneCode();
    }
}
