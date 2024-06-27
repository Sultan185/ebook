<?php

namespace App\Http\Controllers\API\V2;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with(['books',  'images' => function ($query) {
            $query->where('type', 'category_image');
        }])->get()->map(function ($category) {
            return [
                'id'=>$category->id,
                'category_name' => $category->getTranslation('category_name', 'en'),
                'books_count' => $category->books->count(),
                'image' => $category->images->isEmpty() ? null : $category->images->first()->src,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'All categories retrieved successfully!',
            'data' => [
                'categories' => $categories,
            ],
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
