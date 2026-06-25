<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\HomePageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function __construct(public HomePageService $homePageService){}
    public function index() : JsonResponse
    {
        return $this->homePageService->index();
    }
}
