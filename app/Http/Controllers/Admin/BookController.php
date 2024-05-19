<?php

namespace App\Http\Controllers\Admin;

use App\Models\Book;
use App\Models\User;
use App\Models\admin;
use App\Models\Image;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        $users = User::all();
        $authors = Author::all();
        return view('admin.book.create', compact('categories', 'users', 'authors'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title_en' => 'required|string',
            'title_ar' => 'required|string',
            'description' => 'required|string',
            'author_id' => 'nullable|exists:authors,id',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'pdf' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $userId = auth('admin')->user()->id;

        $book = Book::create([
            'title' => ['en' => $request->title_en, 'ar' => $request->title_ar],
            'description' => $request->input('description'),
            'publication_year' => $request->input('publication_year'), // If you have a publication_year field in the form
            'author_id' => $request->input('author_id'),
            'category_id' => $request->input('category_id'),
            'failure_type' => 'admin',
            'failure_id' => $userId,
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('Books/images', 'public');
            $book->images()->create([
                'src' => $imagePath,
                'type' => 'books',
            ]);
        }

        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('Books/pdf', 'public');
            $book->images()->create([
                'src' => $pdfPath,
                'type' => 'pdf',
            ]);
        }

        return redirect()
            ->route('admin.book.data')
            ->with('success', 'Book created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $books = Book::all();
        return view('admin.book.data-book', compact('books'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $book = Book::find($id);
        $categories = Category::all();
        $users = User::all();
        $authors = Author::all();
        return view('admin.book.edit', compact('book', 'categories', 'users', 'authors'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'title_en' => 'required|string',
            'title_ar' => 'required|string',
            'description' => 'required|string',
            'publication_year' => 'nullable|integer',
            'author_id' => 'nullable|string',
            'category_id' => 'nullable|string',
            'pdf' => 'nullable|mimes:pdf,doc,docx|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Find the book by ID
        $book = Book::find($id);

        // Update book data
        $book->update([
            'title' => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'description' => $request->input('description'),
            'publication_year' => $request->input('publication_year'),
            'author_id' => $request->input('author_id'),
            'category_id' => $request->input('category_id'),
        ]);

        // Handle image upload logic if a new image is provided
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('Books/images', 'public');
            // Update the book's image path
            $book->images()->update([
                'src' => $imagePath,
            ]);
        }

        // Handle PDF upload logic if a new PDF is provided
        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('Books/pdf', 'public');
            // Update the book's PDF path
            $book->images()->update([
                'src' => $pdfPath,
            ]);
        }

        return redirect()
            ->route('admin.book.data')
            ->with('success', 'Book updated successfully!');
    }

    public function updateStatus(Request $request, Book $book)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);
        $status = $request->input('status');
        $book->status = $status;
        $book->save();
        return redirect()
            ->back()
            ->with('success', 'Book status updated successfully.');
    }
    public function destroy($id)
    {
        $book = Book::find($id);
        if ($book->usersWhoSaved()->detach()) {
            $book->usersWhoSaved()->detach();
        }

        $book->delete();

        return redirect()
            ->route('admin.book.data')
            ->with('success', 'Book deleted successfully');
    }
}
