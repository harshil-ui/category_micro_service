<?php

namespace App\Models\category;

use App\Models\product\ProductAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryAttribute extends Model
{
    use HasFactory;

    protected $table = 'category_attributes';

    protected $fillable = [
        'category_id', 'sub_category_id', 'name', 'code',
        'data_type', 'is_required', 'is_filterable',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    // Attribute → Product Attribute Values (One-to-Many)
    public function values()
    {
        return $this->hasMany(ProductAttribute::class, 'attribute_id');
    }
}
