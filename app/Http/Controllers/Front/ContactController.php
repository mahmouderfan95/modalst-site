<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\ContactUsRequest;
use App\Services\Front\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(public ContactService $contactService){}
    public function store(ContactUsRequest $request) : JsonResponse
    {
        return $this->contactService->store($request);
    }
}
