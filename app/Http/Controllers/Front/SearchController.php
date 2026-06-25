<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\SearchService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(public SearchService $searchService){}
    public function search(Request $request)
    {
        return $this->searchService->search($request);
    }
}
