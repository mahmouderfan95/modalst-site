<?php
namespace App\Repositories\Front;
use App\Models\Category;
use App\Models\SubCategory;

class CategoryRepository
{
    public function getCategories()
    {
        return SubCategory::query()
            ->select('id','en_name','ar_name','status')
            ->where('category_id',2)
            ->Active()
            ->orderByDesc('ordering')
            ->latest()
            ->take(15)
            ->get();
    }
    public function getModelById($id) : ?Category
    {
        return SubCategory::query()
            ->where('id', $id)
            ->first();
    }
    private function getModel() : Category
    {
        return new Category();
    }
}
