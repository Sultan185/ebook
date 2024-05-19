<?php

namespace App\Http\Controllers\API\version1\category;

use DB;
use App\Models\Book;
use App\Models\Category;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CategoryRequest;

class CategoryController extends Controller
{
    use HttpResponse;
    public function index()
    {
        $categories = Category::all();
      
        if ($categories) {
                return $this->success('All categories obtained successfully!', 200, [
                    "categories"=>$categories,
                
                ]);
            } else {
                return $this->error('Failed to get all categories!', 403);
            }
    }
    public function show($id)
    {
        $category= Category::find($id);
         if ($category) {
            return $this->success(' category obtained successfully!', 200, [
                "category"=>$category,
            ]);
        } else {
            return $this->error('Failed to get category,category not found!', 403);
        }
    }



    public function store(CategoryRequest $request)
    {
        $request->validated($request->all());

        $originalName = time() . '_' . $request->file('image')->getClientOriginalName();

        $imagePath = $request->file('image')->storeAs('categories/', $originalName, 'public');

        $category = Category::create([
            'category_name' => ['en' => $request->category_name, 'ar' => $request->category_name_ar],
        ]);

         $image=$category->images()->create([
            'src' => $imagePath,
            'type' => 'category_image',

        ]);
          if ($category) {
            return $this->success('Category created successfully!', 200, [
                "category"=>$category,
                // "image"=>base64_encode($imagePath)
                "image"=>$image
            ]);
        } else {
            return $this->error('Failed to create category!', 403);
        }
       
    }
    public function destroy($id)
{
     $category=Category::find($id);
    
        if (!$category) {
            return $this->error('category not found',403);
        }
    $books = $category->books;

    // Loop through the books and delete related records in the 'saves','ratings','images' tables for each book
    foreach ($books as $book) {
        \DB::table('saves')->where('book_id', $book->id)->delete();
        \DB::table('images')->where('imageable_id', $book->id)
            ->delete();
        \DB::table('ratings')->where('rateable_id', $book->id)->where('status',"approved")
            ->delete();
    }

    // Now, delete all associated books
    foreach ($books as $book) {
        $book->delete();
    }

    // Finally, delete the category
  $categorydeleted=  $category->delete();

    \DB::table('images')->where('imageable_id', $category->id)
        ->delete();
        if ($categorydeleted) {
            return $this->success('Category and associated books deleted successfully!', 200, [
                "category" => $category,
            ]);
        } else {
            return $this->error('Failed to delete category and associated books!', 403);
        }
}

    public function update($id, CategoryRequest $request)
    {
    
     $category=Category::find($id);
    
        if (!$category) {
            return $this->error('category not found',403);
        }
    
        $request->validated($request->all());

       $categoryUpdated=  $category->update([
            'category_name' => ['en' => $request->category_name, 'ar' => $request->category_name_ar],
        ]);
        if ($categoryUpdated) {
            return $this->success('Category updated successfully!', 200, [
                "category" => $category,
            ]);
        }else{ return $this->error('Failed to update category!', 403);}
    }

}
