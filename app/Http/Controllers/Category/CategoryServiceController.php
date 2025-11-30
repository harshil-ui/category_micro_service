<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryServiceController extends Controller
{
    public function __construct(private CategoryService $categoryService) {}

    public function listCategory()
    {
        return response()->json(
            [
                'status' => true,
                'data' => $this->categoryService->displayCategory(),
            ]
        );
    }

    public function listSubCategory($id)
    {
        return response()->json(
            [
                'status' => true,
                'data' => $this->categoryService->displaySubCategory($id),
            ]
        );
    }

    public function listProducts($id)
    {
        return response()->json(
            [
                'status' => true,
                'data' => $this->categoryService->displayProducts($id),
            ]
        );
    }
}
