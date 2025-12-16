<?php

namespace App\Repositories\Category;

use App\Models\category\Category;
use Illuminate\Support\Facades\Cache;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function get()
    {
        return Category::select('id', 'title', 'image', 'icon', 'has_subdata')
            ->where(['parent_id' => 0, 'status' => 1])
            ->get();
    }

    public function getTopRootParent($categoryId)
    {
        $category = Category::with(['subCategory.subSubCategory:id,slug,parent_id'])->find($categoryId);

        if ($category->parent_id == '0') {
            return $category;
        }
        return $this->getTopRootParent($category->getParentCategory());
    }

    public function getTopRootParentSlug($id)
    {
        $category = Category::select('id', 'slug', 'parent_id')
            // ->with([
            //     'subCategory:id,slug,parent_id',
            //     'subCategory.subSubCategory:id,slug,parent_id',
            // ])
            ->find($id);

        if ($category['parent_id'] == '0') {
            return $category;
        }
        return $this->getTopRootParentSlug($category->getParentCategory());
    }

    public function list()
    {
        return Cache::remember('categories', now()->addDays(15), function () {
            return Category::with('subCategory')
                ->select('id', 'title', 'image', 'icon', 'has_subdata', 'slug')
                ->where('status', 1)
                ->where('parent_id', '0')
                ->get();
        });
    }
}
