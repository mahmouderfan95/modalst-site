<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\Cart\StoreRequest;
use App\Services\Front\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(public CartService $cartService){}
    public function index()
    {
        return $this->cartService->index();
    }
    public function store(StoreRequest $request)
    {
        return $this->cartService->store($request);
    }
    public function destroy(int $id)
    {
        return $this->cartService->destroy($id);
    }
}
