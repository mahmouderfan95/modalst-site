<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\CurrencyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function __construct(public CurrencyService $currencyService){}
    public function index() : JsonResponse
    {
        return $this->currencyService->index();
    }
}
