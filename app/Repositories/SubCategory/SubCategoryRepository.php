<?php

namespace App\Repositories\SubCategory;

use App\Models\category\Category;

class SubCategoryRepository implements SubCategoryRepositoryInterface
{
    public function get($categoryId)
    {
        return Category::with(['subCategory.subSubCategory:id,slug,parent_id'])->find($categoryId);
    }

    public function root($subCategoryId)
    {
        $subCategory = Category::find($subCategoryId);
        return $subCategory->getTopSecondRootParentCategory($subCategory);
    }

    public function slug($slug)
    {
        return Category::find($slug);
    }

    public function subCategorySlug($slug)
    {
        return Category::where('id', $slug)->first();
    }
}
