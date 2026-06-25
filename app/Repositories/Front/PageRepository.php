<?php
namespace App\Repositories\Front;
use App\Enums\StatusEnum;
use App\Models\OurService;
use App\Models\Page;

class PageRepository
{
    public function getPages()
    {
        return $this->getModel()::query()
            ->select('id','key','ar_name','en_name','ar_value','en_value','status')
            ->where('status',StatusEnum::ACTIVE)
            ->get();
    }
    public function getModeByKey($key) : ?Page
    {
        return $this->getModel()::query()
            ->where('key', $key)
            ->where('status',StatusEnum::ACTIVE)
            ->first();
    }

    public function getOurServices()
    {
        $type = request()->input('type');
        return OurService::query()
            ->select('id','ar_title','en_title','ar_description','en_description','status','type')
                ->when($type,function($q,$type){
                    $q->where('type',$type);
                })
            ->where('status',StatusEnum::ACTIVE)
            ->take(6)
            ->get();
    }
    private function getModel() : Page
    {
        return new Page();
    }
}
