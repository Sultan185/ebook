<?php

namespace App\Http\Controllers\API\V2;

use App\Models\Author;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = Author::with(['ratings', 'image'])->get()->map(function ($author) {
            return [
                'name' => $author->getTranslation('name', 'en'),
                'ratings' => $author->ratings->pluck('rating')->avg(),
                'books_count' => $author->books->count(),
                'image' => $author->image->pluck('src')->first(), 
            ];
        });

        if ($authors->isNotEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'All authors obtained successfully!',
                'data' => [
                    'authors' => $authors,
                ],
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get authors!',
            ], 404);
        }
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
