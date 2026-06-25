<?php
namespace App\Repositories\Front;
use App\Enums\StatusEnum;
use App\Models\User;
use App\Models\VendorDetail;
use App\Models\VendorFollower;
use Illuminate\Support\Collection;

class VendorRepository
{
    public function getUserFollowing($userId)
    {
        $vendorIds = VendorFollower::where('user_id', $userId)
            ->pluck('vendor_id');
        $vendor = request()->input('name');
        return $this->getModel()::with(['user' => function ($q) {
            $q->withCount(['products', 'followers']);
        }])
            ->whereIn('user_id', $vendorIds)
            ->when($vendor, function ($q, $vendor) {
                $q->where('brand_name', 'like', '%' . $vendor . '%');
                $q->orWhere('legal_store_name', 'like', '%' . $vendor . '%');
            })
            ->orderByDesc('id')
            ->paginate(8);
    }
    public function getVendorsWithPaginate($request)
    {
        $isPaginate = $request->input('is_paginate',true);
        $name = $request->input('name');
        $query = $this->getModel()::query()
            ->with([
                'user' => function ($q) {
                    $q->withCount('followers','products');
                }
            ])
            ->select('id','user_id','legal_store_name','brand_name','status','created_at')
            ->when($name,function($q,$name){
                $q->where('brand_name', 'like', '%' . $name . '%');
                $q->orWhere('legal_store_name', 'like', '%' . $name . '%');
            })
            ->where('status', 'approved')
            ->orderByDesc('id');
            return $isPaginate
                ? $query->paginate(10)
                : $query->get();
    }
    public function checkVendor($vendorId)
    {
        return User::query()->where('id', $vendorId)
            ->has('vendor')
            ->where('status',StatusEnum::ACTIVE)
            ->first();
    }
    public function getVendors() : Collection
    {
        return $this->getModel()::query()
            ->with('user')
            ->select('id','user_id','legal_store_name','brand_name','status')
            ->where('status', 'approved')
            ->orderByDesc('id')
            ->take(8)
            ->get();
    }
    public function getVendorById($id)
    {
        return $this->getModel()->query()
            ->with([
                'user' => function ($q) {
                    $q->with([
                        'products.category',
                        'products.media',
                        'products.vendor.vendor',
                        'products.currency',
                        'followers:id,user_id,vendor_id'
                    ])
                    ->withCount(['products', 'followers']);
                }
            ])
            ->select('id','user_id','legal_store_name','brand_name','status')
            ->where('user_id',$id)
            ->where('status','approved')
            ->first();
    }
    private function getModel() :VendorDetail
    {
        return new VendorDetail();
    }
}
