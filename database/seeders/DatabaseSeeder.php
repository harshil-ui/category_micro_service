<?php

namespace Database\Seeders;

use App\Models\category\Category;
use App\Models\category\CategoryAttribute;
use App\Models\category\SubCategory;
use App\Models\product\Product;
use App\Models\product\ProductAttribute;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 5; $i++) {

            // Create Category
            $category = Category::create([
                'name' => "Category $i",
                'level' => 1,
            ]);

            // Create Subcategories under this Category
            for ($j = 1; $j <= 3; $j++) {

                $subcategory = SubCategory::create([
                    'category_id' => $category->id,
                    'name' => "Subcategory {$i}-{$j}",
                    'level' => 2,
                ]);

                // Create attributes under the subcategory
                for ($k = 1; $k <= 5; $k++) {

                    $attribute = CategoryAttribute::create([
                        'category_id' => $category->id,
                        'sub_category_id' => $subcategory->id,
                        'name' => "Attribute {$i}-{$j}-{$k}",
                        'code' => "attr_{$i}_{$j}_{$k}",
                        'data_type' => ['text', 'number', 'decimal', 'boolean', 'date', 'json'][array_rand([0, 1, 2, 3, 4, 5])],
                        'is_required' => rand(0, 1),
                        'is_filterable' => rand(0, 1),
                    ]);
                }
            }

            // Create Products under this Category
            for ($p = 1; $p <= 10; $p++) {

                $product = Product::create([
                    'category_id' => $category->id,
                    'name' => "Product {$i}-{$p}",
                    'sku' => "SKU{$i}{$p}".rand(100, 999),
                    'price' => rand(100, 9999),
                    'stock' => rand(1, 50),
                ]);

                // Fetch all attributes belonging to this category
                // $attributes = CategoryAttribute::where('category_id', $category->id)->get();

                // foreach ($attributes as $attr) {

                //     $valueText = null;
                //     $valueNumber = null;
                //     $valueDecimal = null;
                //     $valueBoolean = null;
                //     $valueDate = null;
                //     $valueJson = null;

                //     switch ($attr->data_type) {
                //         case 'text':    $valueText = "Sample Text {$i}{$p}";
                //             break;
                //         case 'number':  $valueNumber = rand(1, 999);
                //             break;
                //         case 'decimal': $valueDecimal = rand(10, 1000) / 10;
                //             break;
                //         case 'boolean': $valueBoolean = rand(0, 1);
                //             break;
                //         case 'date':    $valueDate = now()->subDays(rand(1, 100));
                //             break;
                //         case 'json':    $valueJson = ['sample' => "Value {$i}{$p}"];
                //             break;
                //     }

                //     ProductAttribute::create([
                //         'product_id' => $product->id,
                //         'attribute_id' => $attr->id,
                //         'value_text' => $valueText,
                //         'value_number' => $valueNumber,
                //         'value_decimal' => $valueDecimal,
                //         'value_boolean' => $valueBoolean,
                //         'value_date' => $valueDate,
                //         'value_json' => $valueJson,
                //     ]);
                // }
            }
        }
    }
}
