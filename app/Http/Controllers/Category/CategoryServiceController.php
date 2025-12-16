<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Repositories\Category\CategoryRepositoryInterface;
use App\Repositories\SubCategory\SubCategoryRepositoryInterface;

class CategoryServiceController extends Controller
{
    public function __construct(public CategoryRepositoryInterface $categoryService, public SubCategoryRepositoryInterface $subCategory) {}

    public function listCategory()
    {
        return $this->categoryService->get();
    }

    public function listSubCategory($id)
    {
        return $this->subCategory->get($id);
    }

    public function listProducts($id)
    {
        // return response()->json(
        //     [
        //         'status' => true,
        //         'data' => $this->categoryService->displayProducts($id),
        //     ]
        // );
    }

    public function getSubCategoryRoot($id)
    {
        return $this->subCategory->root($id);
    }

    public function getCategorySlug($slug)
    {
        return $this->subCategory->slug($slug);
    }

    public function categoryBySlug($slug)
    {
        return $this->subCategory->subCategorySlug($slug);
    }

    public function getTopRoot($categoryId)
    {
        return $this->categoryService->getTopRootParent($categoryId);
    }

    public function getTopRootSlug($id)
    {
        return $this->categoryService->getTopRootParentSlug($id);
    }

    public function categoryList()
    {
        return $this->categoryService->list();
    }
}
