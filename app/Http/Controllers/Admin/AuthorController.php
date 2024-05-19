<?php

namespace App\Http\Controllers\Admin;

use DB;
use App\Models\Image;
use App\Models\Author;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return view('admin.author.data-author', compact('authors'));
    }

    public function create()
    {
        $authors = Author::all();
        return view('admin.author.create', compact('authors'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Check if the author's name already exists
        $isUnique = Author::where('name', $request->input('name'))->count() === 0;

        if (!$isUnique) {
            return redirect()->back()->with('error', 'Author with this name already exists.');
        }
        $author = Author::create([
            'name'=>['en' => $request->name, 'ar' => $request->name_ar],
            'description'=>['en'=> $request->description,'ar'=> $request->description_ar],
          
        ]);
        $originalName = time() . '_' . $request->file('image')->getClientOriginalName();
        $imagePath = $request->file('image')->storeAs('Authors/', $originalName, 'public');
        $author->image()->create([
            'src' => $imagePath,
            'type' => 'author_image',
        ]);
        return redirect()->back()->with(
            "success",
            "You have added Authors successfully."
        );
    
    }
    public function edit($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return redirect()->back()->with('error', 'Author not found!');
        }

        return view('admin.author.edit', compact('author'));
    }

    public function update(Request $request, $id)
    {
   
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $author = Author::find($id);

        if (!$author) {
            return redirect()->back()->with('error', 'Author not found!');
        }
        $author->update($validatedData);
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($author->image->first()->src);
            $originalName = time() . '_' . $request->file('image')->getClientOriginalName();
            $imagePath = $request->file('image')->storeAs('Authors/', $originalName, 'public');
            $author->image()->update([
                'src' => $imagePath,
                'type' => 'author_image',
            ]);
        }

        return redirect()->back()>with('success', 'Author updated successfully!');
    }
    public function destroy($id)
    {
        $author = Author::find($id);
        $author->ratings()->delete();
        $author->books()->delete();
        $author->image()->delete();
        $author->delete();
        return redirect()->back()->with('success', 'Author Deleted successfully!');
    }

    public function updateStatus(Request $request, Author $author)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);
        $status = $request->input('status');
        $author->status = $status;
        $author->save();
        return redirect()->back()->with('success', 'Author status updated successfully.');
    }
}
