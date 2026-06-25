<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Services\Front\AttributeOptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttributeOptionController extends Controller
{
    public function __construct(public AttributeOptionService $attributeOptionService){}
    public function colors() : JsonResponse
    {
        return $this->attributeOptionService->getColors();
    }
    public function sizes() : JsonResponse
    {
        return $this->attributeOptionService->getSizes();
    }
    public function dressSizes() : JsonResponse
    {
        return $this->attributeOptionService->dressSizes();
    }
}
