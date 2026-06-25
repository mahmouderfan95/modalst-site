<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(public PageService $pageService){}
    public function index() : JsonResponse
    {
        return $this->pageService->index();
    }
    public function show($key) : JsonResponse
    {
        return $this->pageService->show($key);
    }
    public function ourServices() : JsonResponse
    {
        return $this->pageService->ourServices();
    }
}
