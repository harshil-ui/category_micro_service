<?php

namespace App\Models\product;

use App\Models\category\CategoryAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    use HasFactory;

    protected $table = 'product_attributes';

    protected $fillable = [
        'product_id', 'attribute_id', 'value_text', 'value_number',
        'value_decimal', 'value_boolean', 'value_date', 'value_json',
    ];

    // Relationship: Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relationship: Category Attribute
    public function attribute()
    {
        return $this->belongsTo(CategoryAttribute::class, 'attribute_id');
    }
}
