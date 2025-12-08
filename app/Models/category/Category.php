<?php

namespace App\Models\category;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'category';

    public function getParentCategory()
    {
        return self::find($this->parent_id);
    }

    public function subCategory()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function subSubCategory()
    {
        return $this->hasMany(self::class, 'parent_id');
    }
}
