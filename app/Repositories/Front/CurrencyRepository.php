<?php
namespace App\Repositories\Front;
use App\Enums\StatusEnum;
use App\Models\Currency;
use Illuminate\Support\Collection;

class CurrencyRepository
{
    public function getAllCurrencies() : Collection
    {
        return $this->getModel()::query()
            ->select('id','en_name','ar_name','iso','status')
            ->where('status', StatusEnum::ACTIVE)
            ->orderByDesc('id')
            ->get();
    }
    private function getModel() : Currency
    {
        return new Currency();
    }
}
