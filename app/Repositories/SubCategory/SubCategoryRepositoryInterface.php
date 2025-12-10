<?php

namespace App\Repositories\SubCategory;

interface SubCategoryRepositoryInterface
{
    public function get($categoryId);
    
    public function root($subCategoryId);

    public function slug($slug);

    public function subCategorySlug($slug);
}
