<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{

    public function show($slug)
    {
        $page = Page::where('slug', $slug)->first(); // Use first() instead of get() to retrieve a single page
        if (!$page) {
            abort(404); // Page not found, return a 404 error
        }
        return view('pages.show', compact('page'));
    }

}
