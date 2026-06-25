<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\JoinUsRequest;
use App\Services\Front\JoinUsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JoinUsController extends Controller
{
    public function __construct(public JoinUsService $joinUsService){}
    public function store(JoinUsRequest $request) : JsonResponse
    {
        return $this->joinUsService->store($request);
    }
}
