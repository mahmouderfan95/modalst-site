<?php
namespace App\Repositories\Front;
use App\Models\GeneralSetting;

class SettingRepository
{
    public function getSettings()
    {
        return $this->getModel()::query()
            ->latest()
            ->first();
    }
    private function getModel() : GeneralSetting
    {
        return new GeneralSetting();
    }
}
