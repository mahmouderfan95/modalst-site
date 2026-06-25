<?php
namespace App\Services\Front;
use App\Http\Resources\Front\ContactUsResource;
use App\Repositories\Front\ContactRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ContactService
{
    use ApiResponseAble;
    public function __construct(public ContactRepository $contactRepository){}
    public function store($request) : JsonResponse
    {
        try{
            $contact = $this->contactRepository->createContact($request);
            return $this->ApiSuccessResponse(ContactUsResource::make($contact),'contact created successfully');
        }catch (\Exception $exception){
            Log::error('error for contact use' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
}
