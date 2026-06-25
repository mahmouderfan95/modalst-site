<?php
namespace App\Services\Front;
use App\Enums\StatusEnum;
use App\Http\Resources\Front\Pages\PageResource;
use App\Models\OurService;
use App\Repositories\Front\PageRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Support\Facades\Log;

class PageService
{
    use ApiResponseAble;
    public function __construct(public PageRepository $pageRepository){}
    public function index()
    {
        try{
            $pages = $this->pageRepository->getPages();
            if(!$pages)
                return $this->listResponse([]);
            return $this->ApiSuccessResponse(PageResource::collection($pages),'pages list');
        }catch (\Exception $exception){
            Log::error('get pages' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong');
        }
    }
    public function show($key)
    {
        try{
            $page = $this->pageRepository->getModeByKey($key);
            if(!$page)
                return $this->notFoundResponse();
            return $this->ApiSuccessResponse(PageResource::make($page),'page show');
        }catch (\Exception $exception){
            Log::error('get page details' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong');
        }
    }
    public function ourServices()
    {
        try{
            $services = $this->pageRepository->getOurServices();
            if(!$services->count() > 0)
                return $this->listResponse();
            return $this->ApiSuccessResponse($services,'services list');
        }catch (\Exception $exception){
            Log::error('get page our service' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong');
        }
    }
}
