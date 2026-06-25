<?php
namespace App\Repositories\Front;
use App\Enums\SliderTypeEnum;
use App\Enums\StatusEnum;
use App\Models\Slider;
use Illuminate\Support\Collection;

class SliderRepository
{
    public function getSliderHighlightSection() : Collection
    {
        return $this->getModel()::query()
            ->select('id','media_path','status')
            ->where('status',StatusEnum::ACTIVE)
//            ->where('slider_type',SliderTypeEnum::HIGHLIGHT)
            ->take(4)
            ->orderByDesc('ordering')
            ->latest()
            ->get();
    }
    public function getSliderAds() : Collection
    {
        return $this->getModel()::query()
        ->select('id','ar_title','en_title','ar_subtitle','en_subtitle','ar_button_text','en_button_text','media_path','status')
        ->where('status',StatusEnum::ACTIVE)
//        ->where('slider_type',SliderTypeEnum::SLIDER)
        ->take(4)
        ->orderByDesc('ordering')
        ->latest()
        ->get();
    }
    private function getModel() : Slider
    {
        return new Slider();
    }
}
