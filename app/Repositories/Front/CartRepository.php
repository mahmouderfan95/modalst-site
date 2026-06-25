<?php
namespace App\Repositories\Front;
use App\Enums\CartStatusEnum;
use App\Models\Cart;
use App\Models\User;
use App\Traits\ApiResponseAble;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CartRepository
{
    use ApiResponseAble;
    public function getCart($user): ?Cart
    {
        return $this->getModel()::with('items.attributeOptions')
            ->where('user_id', $user->id)
            ->where('status', CartStatusEnum::PENDING)
            ->first();
    }
    public function createCart($user,$data) : ?Cart
    {
        return $this->getModel()::query()->firstOrCreate(
            [
                'user_id'   => $user->id,
                'vendor_id' => $data['vendor_id'],
                'status'    => CartStatusEnum::PENDING,
            ]
        );
    }
    public function removeItem($user, int $cartItemId)
    {
        $cart = $this->getCart($user);
        try{
            $item = $cart->items()
                ->where('id', $cartItemId)
                ->firstOrFail();
            $item->delete();
        }catch (ModelNotFoundException $e){
            return $this->ApiErrorResponse([],'cart item not found',404);
        }
        $cart->calcTotal();

        return $cart->fresh(['items.attributeOptions', 'items.product']);
    }
    private function getModel() : Cart
    {
        return new Cart();
    }
}
