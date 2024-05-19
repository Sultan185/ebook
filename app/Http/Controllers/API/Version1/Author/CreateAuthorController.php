<?php

namespace App\Http\Controllers\API\Version1\Author;

use DB;
use App\Models\Book;
use App\Models\Author;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Author\CreateAuthorRequest;

class CreateAuthorController extends Controller
{
    use HttpResponse;   
    public function index()
    {
       $authors= Author::all();
        if ($authors) {
            return $this->success('All authors obtained successfully!', 200, [
                'author'=>$authors
            ]);
        } else {
            return $this->error('Failed to get all authors!', 403);
        }
    }
    public function store(CreateAuthorRequest $request)
    {
        $request->validated($request->all());
        $author = Author::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'image'=>$request->image,
        ]);
  
        $originalName = time() . '_' . $request->file('image')->getClientOriginalName();
        $imagePath = $request->file('image')->storeAs('Authors/', $originalName, 'public');
        $author->image()->create([
            'src' => $imagePath,
            'type' => 'author_image',
        ]);
         if ($author) {
            return $this->success(' Author created successfully', 200, [
                'author'=>$author
            ]);
        } else {
            return $this->error('Failed to create author!',403);
        }
    }
     public function updateStatus(Request $request, $id)
    {
        $author= Author::find($id);
        if (!$author) {
            return $this->error('author not found!',403);
        }
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);
        $status = $request->input('status');
        $author->status = $status;
        $author->save();
        if ($author) {
            return $this->success('Status updated successfully', 200, [
                'author statues'=>$author
            ]);
        } else {
            return $this->error('Failed to update status!',403);
        }
    }
 
    public function show($id){
         $author = Author::find($id);
         if ($author) {
            return $this->success('Author obtained successfully!', 200, [
               'author'=>$author,
              
            ]);
        } else {
            return $this->error('Failed to get author,author not found!', 403);
        }
        }

        public function reviewStore(Request $request, $id)
    {
        $author = Author::find($id);
        if ($author) {
        $authorRating=  $author->ratings()->create([
            'rating' => $request->rating,
            'rateable_id' => $request->booking_id,
            'comment' => $request->comment,
            'user_id' => Auth::user()->id,
        ]);
        
            return $this->success('The Author has been rated successfully!', 200, [
               'authorRating'=>$authorRating
            ]);
        } else {
            return $this->error('Failed to rate author,author not found!', 403);
        }
     
    }
      public function update($id, CreateAuthorRequest  $request)
    {
        $author= Author::find($id);
        if (!$author) {
            return $this->error('author not found!',403);
        }
        $request->validated($request->all());

      $authorUpdated=  $author->update([
             'name'=>$request->name,
            'description'=>$request->description,
            'image'=>$request->image,
        ]);
      
         if ($authorUpdated) {
            return $this->success('Author updated successfully!', 200, [
            "author" => $author,
        ]);

        }else{ return $this->error('Failed to update author!', 403);}
    }
   public function destroy($id)
{
    $author=Author::find($id);
    
        if (!$author) {
            return $this->error('author not found',403);
        }
    $books = $author->books;

      // Loop through the books and delete related records in the 'saves','ratings','images' tables for each book
    foreach ($books as $book) {
    \DB::table('saves')->where('book_id', $book->id)->delete();
    \DB::table('images')->where('imageable_id', $book->id)
        ->delete();
    \DB::table('ratings')->where('rateable_id', $book->id)->where('status',"approved")
        ->delete();
    }

    // Delete all associated books
    foreach ($books as $book) {
        $book->delete();
    }

    // Finally, delete the author
   $authoerdeleted= $author->delete();
    
    \DB::table('images')->where('imageable_id', $author->id)
        ->delete();
    \DB::table('ratings')->where('rateable_id', $author->id)->where('status',"approved")
        ->delete();

        if ($authoerdeleted) {
            return $this->success('Author and associated books deleted successfully!', 200, [
                "author" => $author,
            ]);
        }
        else{ return $this->error("Faild to delete author and associated books",403);}
}


    
}
