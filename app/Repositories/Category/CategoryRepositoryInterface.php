<?php

namespace App\Repositories\Category;

interface CategoryRepositoryInterface
{
    public function get();

    public function getTopRootParent($id);

    public function getTopRootParentSlug($id);

    public function list();
}
