<?php

namespace App\Http\Controllers\API\Version1\Book;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Book\CreatBookRequest;
use App\Traits\HttpResponse;

class CreateBookController extends Controller
{
    use HttpResponse;
    public function index()
    {
         $books=Book::all();
         if ($books) {
            return $this->success('All books obtained successfully!', 200, [
                'book' => $books,
            ]);
        } else {
            return $this->error('Failed to get all books!', 403);
        }

    }
    public function show($id)
    {

        $book = Book::find($id);
        if ($book) {
            return $this->success('book obtained successfully!',200, [
                "book"=>$book, 
            ]);
        } if(!$book) {
            return $this->error('Failed to get book ,book not found!', 404);
        }
    }
    public function store(CreatBookRequest $request)
    {
        $userId = auth()->user()->id;
        $request->validated($request->all());
        $book = Book::create([
            'title' => ['en' => $request->title, 'ar' => $request->title_ar],
            'description' => $request->input('description'),
            'publication_year' => $request->input('publication_year'),
            'author_id' => $request->input('author_id'),
            'category_id' => $request->input('category_id'),
            'failure_type' => 'user',
            'failure_id' => $userId,
        ]);

        if ($request->hasFile('image')) {
            $imageOriginalName = $request->file('image')->getClientOriginalName();
            $imagePath = $request->file('image')->storeAs('Books/images', $imageOriginalName, 'public');
            $book->images()->create([
                'src' => $imagePath,
                'type' => 'books'
            ]);
        }

        if ($request->hasFile('pdf')) {
            $pdfOriginalName = $request->file('pdf')->getClientOriginalName();
            $pdfPath = $request->file('pdf')->storeAs('Books/pdf', $pdfOriginalName, 'public');
            $book->images()->create([
                'src' => $pdfPath,
                'type' => 'pdf'
            ]);
        }
        if ($book) {
            return $this->success('Book created successfully!', 200, [
                'book' => $book,
            ]);
        } else {
            return $this->error('Failed to create book!', 403);
        }

    }
    public function updateStatus(Request $request,$id)
    {
         $book= Book::find($id);
        if (!$book) {
            return $this->error('book not found!',403);
        }
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);
        $status = $request->input('status');
        $book->status = $status;
        $book->save();

        if ($status) {
            return $this->success('Status updated successfully!', 200, [
                'book' => $book,
            ]);
        } else {
            return $this->error('Failed to update status!', 403);
        }

    }
    public function savedToggle($id)
    {
          $book= Book::find($id);
        if (!$book) {
            return $this->error('book not found!',403);
        }
        $user = auth()->user();
        $result = $user->booksWhoSaved()->toggle($book->id);

        if ($result['attached']) {
            return $this->success('Book saved successfully', 200, [
                'isSaved' => true,
            ]);
        } else {
            return $this->success('Book removed from saved books', 200, [
                'isSaved' => false,
            ]);
        }
    }
    public function reviewStore(Request $request, $id)
    {
        $book = Book::find($id);
        if ($book) {
            $bookRatings = $book->ratings()->create([
                'rating' => $request->rating,
                'rateable_id' => $request->booking_id,
                'comment' => $request->comment,
                'user_id' => Auth::user()->id,
            ]);


            return $this->success('The book has been rated successfully!', 200, [
                "bookRatings" => $bookRatings,
            ]);
        }else {
            return $this->error('Failed to rate book  ,book not found!', 403);
        }
    }


}
