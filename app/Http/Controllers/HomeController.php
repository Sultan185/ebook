<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Rating;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $searchTerm = $request->input('search');
        $books = Book::where('title', 'like', '%' . $searchTerm . '%')->get();
        // $highestRating = Rating::max('rating');
        $highestRating = Rating::where('status', 'approved')->max('rating')->get();

        $booksWithHighRatings = Book::whereHas('ratings', function ($query) use ($highestRating) {
            $query->where('rating', '=', $highestRating)->where('status','approved');
        })->get();

        return view('home', compact('books','highestRating'));
    }
    public function searchpage(Request $request)
    {
        $page = $request->input('page');
        $books = Book::paginate(3, ['*'], 'page', $page);

        $highestRating = Rating::max('rating');

        $booksWithHighRatings = Book::whereHas('ratings', function ($query) use ($highestRating) {
            $query->where('rating', '=', $highestRating)->where('status','approved');
        })->get();

        return view('home', compact('books','booksWithHighRatings'));
    }
    public function search(Request $request)
    {
        $searchTerm = $request->input('search');

        $books = Book::where(function ($query) use ($searchTerm) {
            $query->where('title->en', 'like', '%' . $searchTerm . '%')->orWhere('title->ar', 'like', '%' . $searchTerm . '%');
        })->get();

        return view('result')->with('books', $books);
    }

    public function viewbook($id)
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
        return view('books.book_details', compact('book', 'bookCategory', 'bookAuthor', 'books', 'rating', 'commentCount', 'size', 'extension'));
    }

    // public function find(Request $request){

    // $searchTerm = $request->input('search');
    // $books=  Book::where('title', 'like', '%' . $searchTerm . '%')->get();
    //     return view('searchresult')->with('books', $books);
    // }
}
