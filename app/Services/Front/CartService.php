<?php
namespace App\Services\Front;
use App\Enums\ProductStockStatusEnum;
use App\Http\Resources\Front\Cart\CartResource;
use App\Models\CartItemAttributeOption;
use App\Repositories\Front\CartItemRepository;
use App\Repositories\Front\CartRepository;
use App\Repositories\Front\ProductRepository;
use App\Traits\ApiResponseAble;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartService
{
    use ApiResponseAble;
    public function __construct(
        public CartRepository $cartRepository,
        public ProductRepository $productRepository,
        public CartItemRepository $cartItemRepository
    ){}
    public function index()
    {
        try{
            $user = auth('sanctum')->user();
            $cart = $this->cartRepository->getCart($user);
            if(!$cart)
                return $this->ApiErrorResponse([],'cart not found');
            return $this->ApiSuccessResponse(CartResource::make($cart),'cart data');
        }catch (\Exception $exception){
            Log::error('get cart' .$exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong',500);
        }
    }
    public function store($request)
    {
        try{
            DB::beginTransaction();
            $data = $request->validated();
            $user = auth('sanctum')->user();
            #get product by id
            $product = $this->productRepository->getModelById($data['product_id']);
            if ($product->stock_status !== ProductStockStatusEnum::IN_STOCK) {
                return $this->ApiErrorResponse([], 'This product is out of stock',422);
            }

            if ($product->available_quantity < $data['quantity']) {
                return $this->ApiErrorResponse([], 'Not enough quantity available',422);
            }
            #create cart
            $cart = $this->cartRepository->createCart($user,$data);
            $data['product_json'] = [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => $product->price,
            ];
            #create cart item
            $cartItem = $this->cartItemRepository->createItem($cart,$data);
            if (!empty($data['attribute_option_ids'])) {
                foreach ($data['attribute_option_ids'] as $optionId) {
                    CartItemAttributeOption::updateOrCreate(
                        [
                            'cart_item_id' => $cartItem->id,
                            'attribute_option_id' => $optionId,
                        ],
                        []
                    );
                }
            }
            $cart->load('user.userDetails','vendor.vendor','items.attributeOptions','items.product');
            $cart->calcTotal();
            DB::commit();
            return $this->ApiSuccessResponse(CartResource::make($cart->refresh('user.userDetails','vendor.vendor','items.attributeOptions','items.product')),'Cart created successfully');
        }catch (\Exception $exception){
            DB::rollBack();
            Log::error('create cart error' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong');
        }
    }
    public function destroy(int $cartItemId)
    {
        try{
            $user = auth('sanctum')->user();
            $cart = $this->cartRepository->getCart($user);
            try{
                $item = $cart->items()
                    ->where('id', $cartItemId)
                    ->firstOrFail();
                $item->delete();
            }catch (ModelNotFoundException $e){
                return $this->ApiErrorResponse([],'cart item not found',404);
            }
            $cart->calcTotal();
            return $this->ApiSuccessResponse(CartResource::make($cart->fresh(['items.attributeOptions', 'items.product'])),'item deleted successfully');
        }catch (\Exception $exception){
            Log::error('delete cart error' . $exception->getMessage());
            return $this->ApiErrorResponse([],'something went wrong');
        }
    }
}
