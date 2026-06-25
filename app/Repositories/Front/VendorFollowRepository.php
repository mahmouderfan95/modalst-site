<?php
namespace App\Repositories\Front;
use App\Models\VendorFollower;

class VendorFollowRepository
{
    public function createFollow($userId, $vendorId)
    {
        return $this->getModel()::query()->create([
           'user_id' => $userId,
           'vendor_id' => $vendorId
        ]);
    }
    public function getFollow($userId, $vendorId)
    {
        return $this->getModel()::query()
            ->where('user_id', $userId)
            ->where('vendor_id', $vendorId)
            ->first();
    }
    private function getModel() : VendorFollower
    {
        return new VendorFollower();
    }
}
