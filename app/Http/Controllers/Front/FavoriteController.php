<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\Favourites\ToggleRequest;
use App\Services\Front\FavoriteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function __construct(public FavoriteService $favoriteService){}
    public function toggle(ToggleRequest $request): JsonResponse
    {
        return $this->favoriteService->toggle($request->product_id);
    }

    public function index(): JsonResponse
    {
        return $this->favoriteService->list();
    }
}
