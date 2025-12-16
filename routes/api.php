<?php

use App\Http\Controllers\Category\CategoryServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(CategoryServiceController::class)->group(function() {
    Route::get('get-category', 'listCategory')->name('category.index');

    Route::get('get-sub-category/{id}', 'listSubCategory')->name('sub.category.index');

    Route::get('get-second-root/{sub_category_id}', 'getSubCategoryRoot')->name('sub.category.root');

    Route::get('categories/{categorySlug}/sub-categories', 'getCategorySlug')->name('sub.category.slug');

    Route::get('category/{slug}', 'categoryBySlug')->name('category.slug');

    Route::get('get-top-root-parent-category/{category}', 'getTopRoot')->name('top.root');

    Route::get('get-top-root-parent-category-slug/{catogry}', 'getTopRootSlug')->name('top.root.slug');

    Route::get('get-category-list', 'categoryList')->name('category.list');
});
