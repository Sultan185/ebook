<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Image;
use App\Models\Author;
use App\Models\Cart;
use App\Models\Rating;
use App\Models\Category;
use App\Models\UserOrder;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        // $rating = Rating::where(['rateable_id' => $books->id, 'status' => "approved"])->pluck('rating')->avg();
        return view('books.all_book', compact('books'));
    }

    public function downloadShow($id)
    {
        $book = Book::findOrFail($id);
        $books = Book::where('category_id', $book->category_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();
        $rating = Rating::where(['rateable_id' => $id, 'status' => 'approved'])
            ->pluck('rating')
            ->avg();
        $image = $book
            ->images()
            ->where('type', 'pdf')
            ->first();

        $src = $image->src;
        $extension = pathinfo($src, PATHINFO_EXTENSION);
        // dd($extension);
        $sizeInBytes = filesize(storage_path('app/public/' . $src));
        $sizeInKB = $sizeInBytes / 1024;
        $sizeInMB = $sizeInKB / 1024;
        $size = number_format($sizeInMB, 3);
        // dd($size);
        $rating = Rating::where(['rateable_id' => $id, 'status' => 'approved'])
            ->pluck('rating')
            ->avg();

        $commentCount = $book->ratings
            ->where('status', 'approved')
            ->whereNotNull('comment')
            ->count();
        if (!$book) {
            abort(404);
        }
        $bookCategory = Book::where('category_id', $book->category_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();
        $bookAuthor = Book::where('author_id', $book->author_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();
        return view('books.downloadBook', compact('book', 'bookCategory', 'bookAuthor', 'books', 'rating', 'commentCount', 'size', 'extension'));
    }

    public function create()
    {
        $categories = Category::all();
        $users = User::all();
        $authors = Author::all();
        return view('books.insert', compact('categories', 'users', 'authors'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'description' => 'required|string',
            'language' => 'nullable|string',
            'publication_year' => 'nullable|integer',
            'category_id' => 'required|string',
            'author_id' => 'required|string',
            'pdf' => 'required|mimes:pdf,doc,docx|max:2048',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $book = Book::create([
            'title' => ['en' => $request->title, 'ar' => $request->title_ar],
            'description' => $request->input('description'),
            'publication_year' => $request->input('publication_year'),
            'failure_type' => 'user',
            'failure_id' => $user->id,
            'author_id' => $request->input('author_id'),
            'category_id' => $request->input('category_id'),
        ]);

        // Validations passed, create the book record

        if ($request->hasFile('image')) {
            $imageOriginalName = $request->file('image')->getClientOriginalName();
            $imagePath = $request->file('image')->storeAs('Books/images', $imageOriginalName, 'public');
            $book->images()->create([
                'src' => $imagePath,
                'type' => 'books',
            ]);
        }

        if ($request->hasFile('pdf')) {
            $pdfOriginalName = $request->file('pdf')->getClientOriginalName();
            $pdfPath = $request->file('pdf')->storeAs('Books/pdf', $pdfOriginalName, 'public');
            $book->images()->create([
                'src' => $pdfPath,
                'type' => 'pdf',
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Book created successfully!');
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);
        $books = Book::where('category_id', $book->category_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();
        $rating = Rating::where(['rateable_id' => $id, 'status' => 'approved'])
            ->pluck('rating')
            ->avg();
        $image = $book
            ->images()
            ->where('type', 'pdf')
            ->first();

        $src = $image->src;
        $extension = pathinfo($src, PATHINFO_EXTENSION);
        // dd($extension);
        $sizeInBytes = filesize(storage_path('app/public/' . $src));
        $sizeInKB = $sizeInBytes / 1024;
        $sizeInMB = $sizeInKB / 1024;
        $size = number_format($sizeInMB, 3);
        // dd($size);
        $rating = Rating::where(['rateable_id' => $id, 'rateable_type' => 'App\Models\Book', 'status' => 'approved'])
            ->pluck('rating')
            ->avg();

        $commentCount = $book->ratings
            ->where('status', 'approved')
            ->whereNotNull('comment')
            ->count();
        if (!$book) {
            abort(404);
        }

        $bookCategory = Book::where('category_id', $book->category_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();
        $bookAuthor = Book::where('author_id', $book->author_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();
        return view('books.book_details', compact('book', 'bookCategory', 'bookAuthor', 'books', 'rating', 'commentCount', 'size', 'extension'));
    }

    public function savedToggle(Book $book)
    {
        $user = auth()->user();
        $result = $user->booksWhoSaved()->toggle($book->id);
        return response()->json([
            'status' => 'success',
            'isSaved' => count($result['detached']),
        ]);
    }
    public function ShowBestBooks()
    {
        $savedBooks = auth()
            ->user()
            ->booksWhoSaved()
            ->get();

        return view('books.best_books', ['savedBooks' => $savedBooks]);
    }

    public function reviewStore(Request $request, $id)
    {
        $book = Book::find($id);
        $book->ratings()->create([
            'rating' => $request->rating,
            'rateable_id' => $request->booking_id,
            'comment' => $request->comment,
            'user_id' => Auth::user()->id,
        ]);

        return redirect()
            ->back()
            ->with('flash_msg_success', 'Your review has been submitted Successfully,');
    }

    public function search(Request $request)
    {
        if (request('search')) {
            $book = Book::where('title', 'like', '%' . request('search') . '%')->get();
        } else {
            $book = User::all();
        }
        return view('layouts.app', compact('book'));
    }

    public function downloadBook($id)
    {
        $book = Book::find($id);
        $book->increment('downloaded_count');
        $book->save();
        return response()->download(
            storage_path(
                'app/public/' .
                    $book
                        ->images()
                        ->where('type', 'pdf')
                        ->first()->src,
            ),
        );
    }
    public function add_cart($id) {
        $book = Book::find($id);
    
        if ($book) {
            $check_exist = Cart::where([
                'user_id' => Auth::user()->id,
                'book_id' => $id,
                'status' => 'new'
            ])->first();
    
            if ($check_exist) {
                $check_exist->count++;
                $check_exist->save();
            } else {
                $cart = new Cart();
                $cart->book_id = $id;
                $cart->user_id = Auth::user()->id;
                $cart->save();
            }
    
            return redirect()
                ->back()
                ->with('success', 'Book added successfully!');
        } else {
            return redirect()
                ->back()
                ->with('error', 'Book does not exist.');
        }
    }
    
}
