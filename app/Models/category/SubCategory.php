<?php

namespace App\Models\category;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;

    protected $table = 'subcategories';

    protected $fillable = ['category_id', 'name', 'level'];

    // Subcategory → Category (Inverse)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Subcategory → Attributes (One-to-Many)
    public function attributes()
    {
        return $this->hasMany(CategoryAttribute::class, 'sub_category_id');
    }
}
