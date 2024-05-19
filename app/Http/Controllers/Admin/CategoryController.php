<?php

namespace App\Http\Controllers\Admin;

use App\Models\Image;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.category-data', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $trans = Category::where('category_name->ar')->get();
        return view('admin.category.create', compact('categories', 'trans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $originalName = time() . '_' . $request->file('image')->getClientOriginalName();

        $imagePath = $request->file('image')->storeAs('categories/', $originalName, 'public');

        $category = Category::create([
            'category_name' => ['en' => $request->category_name, 'ar' => $request->category_name_ar],
        ]);

        $category->images()->create([
            'src' => $imagePath,
            'type' => 'category_image',

        ]);
        return redirect()->route('categories.create')->with(
            "success",
            "<strong>Success!</strong> You have added category successfully."
        );
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = Category::find($id);
        return view('admin.category.edit', compact('category'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $category = Category::find($id);
        if (!$category) {
            return redirect()->route('categories.index')->with('error', 'Category not found!');
        }
        $category->category_name = ['en' => $request->category_name, 'ar' => $request->category_name_ar];
        $category->save();
        if ($request->hasFile('image')) {
            // dd($category->images->first()->src);
            Storage::disk('public')->delete($category->images->first()->src);

            $originalName = time() . '_' . $request->file('image')->getClientOriginalName();
            $imagePath = $request->file('image')->storeAs('categories/', $originalName, 'public');
            $category->images()->update([
                'src' => $imagePath,
                'type' => 'category_image',
            ]);
        }
        return redirect()->route('admin.categories.data')->with('success', 'Category updated successfully!');
    }


    public function destroy($id)
    {
        Category::destroy($id);
        return redirect()->route('admin.categories.data')->with('success', 'Category Deleted');
    }
}
