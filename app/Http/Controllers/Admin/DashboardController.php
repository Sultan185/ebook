<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Page;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        $books=Book::all();
        $users=User::all();
        $rates=Rating::all();
        $authors=Author::all();
        $categories=Category::all();
        $contact=Contact::all();
        $pages=Page::all();
        return view('admin.index' ,compact('books','users','rates','authors','categories','contact','pages')) ;
    }
// note this user to return table user in admin panal
    // public function getUser(){
    //     $users=User::all();
    //     return view('admin.user.show_user',compact('users'));

    // }
}
