<?php

namespace App\Repositories\SubCategory;

use App\Models\category\Category;

class SubCategoryRepository implements SubCategoryRepositoryInterface
{
    public function get($categoryId)
    {
        $category = Category::with(['subCategory.subSubCategory:id,slug,parent_id'])->find($categoryId);

        // return response()->json([
        //     'status' => 1,
        //     'category' => $category, // This is the Eloquent Model instance
        // ], 200);

        return $category;
    }
}
