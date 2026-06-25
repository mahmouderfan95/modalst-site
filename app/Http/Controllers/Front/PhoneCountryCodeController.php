<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\PhoneCountryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PhoneCountryCodeController extends Controller
{
    public function __construct(public PhoneCountryService $phoneCountryService){}
    public function index() : JsonResponse
    {
        return $this->phoneCountryService->index();
    }
}
