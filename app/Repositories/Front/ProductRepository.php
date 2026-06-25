<?php
namespace App\Repositories\Front;
use App\Enums\StatusEnum;
use App\Models\Product;
use Illuminate\Support\Collection;

class ProductRepository
{
    public function getModelById(int $id): ?Product
    {
        return $this->getModel()::query()->where("id", $id)->first();
    }
    public function getProductDetails($id) : ?Product
    {
        $user = auth('sanctum')->user();
        $product = $this->getModel()::query()
            ->withExists([
                'favoredByUsers as is_fav' => function ($q) use ($user) {
                    if ($user) {
                        $q->where('user_id', $user->id);
                    } else {
                        $q->whereRaw('1 = 0');
                    }
                }
            ])
            ->with(
                'category:id,ar_name,en_name',
                'vendor.vendor',
                'currency:id,ar_name,en_name,iso',
                'media:id,product_id,media_path,is_main',
                'attributeOptions'
            )
            ->find($id);

        if (!$product) {
            return null;
        }
        $similarProducts = $this->getModel()::query()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(
                'vendor:id,full_name',
                'media:id,product_id,media_path,is_main'
            )
            ->paginate(10);
        $product->setRelation('similar_products', $similarProducts);

        return $product;
    }
    public function getTopProducts()
    {
        $user = auth('sanctum')->user();
        return $this->getModel()::query()
            ->withExists([
                'favoredByUsers as is_fav' => function ($q) use ($user) {
                    if ($user) {
                        $q->where('user_id', $user->id);
                    } else {
                        $q->whereRaw('1 = 0');
                    }
                }
            ])
            ->with(['category:id,en_name,ar_name','vendor.vendor','currency:id,iso','media:id,media_path,product_id'])
            ->addSelect(['id','ar_name','en_name','category_id','vendor_id','price','currency_id'])
            ->where('status',StatusEnum::ACTIVE)
            ->whereHas('vendor.vendor', function ($q) {
                $q->where('status', 'approved');
            })
            ->orderByDesc('id')
            ->paginate(8);
    }
    public function getLatestProducts() :Collection
    {
        $user = auth('sanctum')->user();
        return $this->getModel()::query()
            ->withExists([
                'favoredByUsers as is_fav' => function ($q) use ($user) {
                    if ($user) {
                        $q->where('user_id', $user->id);
                    } else {
                        $q->whereRaw('1 = 0');
                    }
                }
            ])
            ->with(['category:id,en_name,ar_name','vendor.vendor','currency:id,en_name,ar_name,iso','media:id,media_path,product_id'])
            ->addSelect(['id','ar_name','en_name','category_id','vendor_id','price','currency_id'])
            ->where('status',StatusEnum::ACTIVE)
            ->whereHas('vendor.vendor', function ($q) {
                $q->where('status', 'approved');
            })
            ->orderByDesc('id')
            ->take(4)
            ->get();

    }
    private function getModel() : Product
    {
        return new Product();
    }
}
