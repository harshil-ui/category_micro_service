<?php

namespace App\Repositories\Category;

use App\Models\category\Category;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function get()
    {
        return Category::select('id', 'title', 'image', 'icon', 'has_subdata')
            ->where(['parent_id' => 0, 'status' => 1])
            ->get();
    }
}
