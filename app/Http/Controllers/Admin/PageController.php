<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;


class PageController extends Controller
{

    // public function dataPages()
    // {

    //     $dataPages = Page::all();
    //     return view('', compact('dataPages'));
    // }
    public function show($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        return view('pages.show', compact('page'));
    }
    public function dataPages()
    { $dataPages = Page::all();
        return view('admin.Page.Pages-Data', compact('dataPages'));

    }

    public function create()
    {

        return view('admin.Page.createPage');
    }

    public function edit($id)
    {
        $page = Page::find($id);
        return view('admin.Page.edit', compact('page'));
    }


    public function update(Request $request, $id)
    {
        $page = Page::find($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        $page->update([
            'title' => $request->input('title'),
            'slug' => Str::slug($request->input('title')),
            'content' => $request->input('content'),
        ]);
        return redirect()->route('admin.pagesData')->with('success', 'Page updated successfully!');
    }





    public function store(Request $request)
    {
        // Validate the form data
       $validation= $request->validate([
        'title' => 'unique:pages|required|string|max:255',
        'content' => 'required|string',
        ]);
        $isUnique = Page::where('title', $request->input('title'))->count() === 0;

        if (!$isUnique) {
            return redirect()->back()->with('error', 'Title must be unique.');
        }

        // Create a new page instance
        $page = new Page();
        $page->title = $request->input('title');
        $page->slug = Str::slug($request->input('title'));
        $page->content = $request->input('content');
        $page->save();

        return redirect()->route('admin.pagesData')->with('success', 'Page created successfully!');
    }

    public function destroy($id)
    {
        Page::destroy($id);
        return redirect()->back()->with('success', 'Page Delete successfully.');
    }
}
