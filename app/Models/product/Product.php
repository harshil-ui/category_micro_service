<?php

namespace App\Models\product;

use App\Models\category\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = ['category_id', 'name', 'sku', 'price', 'stock'];

    // Product → Category (Inverse)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Product → Attribute Values (One-to-Many)
    public function attributeValues()
    {
        return $this->hasMany(ProductAttribute::class);
    }
}
