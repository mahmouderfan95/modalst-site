<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\VendorFollowService;
use Illuminate\Http\Request;

class VendorFollowController extends Controller
{
    public function __construct(public VendorFollowService $vendorFollowService){}
    public function toggleFollow(int $vendorId){
        return $this->vendorFollowService->toggleFollow($vendorId);
    }
}
