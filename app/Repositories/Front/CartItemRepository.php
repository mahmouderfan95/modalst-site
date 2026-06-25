<?php
namespace App\Repositories\Front;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;

class CartItemRepository
{
    public function createItem(Cart $cart,$data) : CartItem
    {
        return $this->getModel()::updateOrCreate(
            [
                'cart_id'   => $cart->id,
                'product_id'=> $data['product_id'],
            ],
            [
                'quantity'  => DB::raw('quantity + '.$data['quantity']),
                'product_json' => $data['product_json'],
                'product_attribute_options_json' => $data['attribute_option_ids'] ?? [],
                'product_discount_json' => [],
            ]
        );
    }
    private function getModel() : CartItem
    {
        return new CartItem();
    }
}
