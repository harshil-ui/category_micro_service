<?php

namespace app\Services;

use App\Models\category\Category;
use App\Models\category\SubCategory;
use App\Models\product\Product;

class CategoryService
{
    public function displayCategory()
    {
        return Category::select('id', 'title', 'image', 'icon', 'has_subdata')
                        ->where(['parent_id' => 0, 'status' => 1])
                        ->get()->toArray();
    }

    public function displaySubCategory($category_id)
    {
        return SubCategory::select('id', 'name', 'category_id')
            ->where('category_id', $category_id)
            ->get()
            ->toArray();
    }

    public function displayProducts($category_id)
    {
        return Product::select('name', 'sku', 'price', 'stock')
            ->where('category_id', $category_id)
            ->get()
            ->toArray();
    }
}
