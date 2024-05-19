<?php

namespace App\Http\Controllers;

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
        $categories = Category::all();
        return view('category.show_category', compact('categories'));
    }
public function categoryBooks($id){
        $category= Category::findOrFail($id);
        $books = $category->books;
        return view('category.ShowCategoryBooks', compact('books'));
}

}
