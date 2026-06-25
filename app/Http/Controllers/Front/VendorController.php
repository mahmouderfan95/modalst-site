<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\VendorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function __construct(public VendorService $vendorService){}
    public function index(Request $request) : JsonResponse
    {
        return $this->vendorService->index($request);
    }
    public function search(Request $request) : JsonResponse
    {
        return $this->vendorService->searchVendors($request);
    }
    public function followings(Request $request) : JsonResponse
    {
        return $this->vendorService->followings($request);
    }
    public function profile($id) : JsonResponse
    {
        return $this->vendorService->profile($id);
    }
    public function searchProducts($id,Request $request) : JsonResponse
    {
        return $this->vendorService->searchProducts($id, $request);
    }
}
