<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Image;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        if (request('search')) {
            $searchTerm = request('search');
            $books = Book::where('title', 'like', '%' . $searchTerm . '%')->inRandomOrder()->get();
        } else {
            $books = Book::all();
        }
        return view('authors.show_author', compact('authors', 'books'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $isUnique = Author::where('name', $request->input('name'))->count() === 0;

        if (!$isUnique) {
            return redirect()->back()->with('error', 'Author with this name already exists.');
        }
        $author = Author::create([
            'name' => ['en' => $request->name, 'ar' => $request->name_ar],
            'description' => ['en' => $request->description, 'ar' => $request->description_ar],

        ]);
        $originalName = time() . '_' . $request->file('image')->getClientOriginalName();
        $imagePath = $request->file('image')->storeAs('Authors/', $originalName, 'public');
        $author->image()->create([
            'src' => $imagePath,
            'type' => 'author_image',
        ]);
        return redirect()->back()->with(
            "success",
            __('Thank you for adding a publisher. It will be reviewed and approved later')
        );
    }

    public function show($id)
    {
        $author = Author::findOrFail($id);
        if (!$author) {
            abort(404);
        };
        if (request('search')) {
            $searchTerm = request('search');
            $books = Book::where('title', 'like', '%' . $searchTerm . '%')
                ->where('author_id', '=', $author->id)
                ->inRandomOrder()->get();
        } else {
            $books = Book::where('author_id', '=', $author->id)->get();
        }
        $bookAuthor = null;
        $firstBook = $author->books()->first();
        if ($firstBook && $firstBook->category_id !== null) {
            $bookAuthor = Book::all();
        } elseif ($firstBook && $firstBook->category_id === null) {
            $bookAuthor = Book::whereNull('category_id')->all();
        } else {
            $bookAuthor = 'notFound';
        }

            // dd($books);
        return view('authors.author_profile', compact('author', 'bookAuthor', 'books'));
    }




    public function reviewStore(Request $request, $id)
    {
        $author = Author::find($id);
        $author->ratings()->create([
            'rating' => $request->rating,
            'rateable_id' => $request->booking_id,
            'comment' => $request->comment,
            'user_id' => Auth::user()->id,
        ]);
        return redirect()->back()->with('flash_msg_success', 'Your review has been submitted Successfully,');
    }
}
