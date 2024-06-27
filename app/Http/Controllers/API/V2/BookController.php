<?php

namespace App\Http\Controllers\API\V2;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with(['author:id,name', 'images' => function ($query) {
            $query->where('type', 'books');
        }])
            ->get()
            ->map(function ($book) {
                return [
                    'id'=>$book->id,
                    'title' => $book->getTranslation('title', 'en'),
                    'author_name' => $book->author->name,
                    'rate' => $book->ratings->avg('rating'),
                    'images' => $book->images->pluck('src'),
                ];
            });

        if ($books->isNotEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'All books obtained successfully!',
                'data' => [
                    'books' => $books,
                ],
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get all books!',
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
