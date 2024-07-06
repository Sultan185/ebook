<?php

use App\Models\Book;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StripePaymentController;

use App\Http\Controllers\ContactsController;
use App\Http\Controllers\LanguagesController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\Admin\ContactContorller;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/chat/{title}', [ChatController::class, 'chat'])->name('chatgpt');

Auth::routes();
// Route::post('/chat', 'ChatController@chat');
// Route::get('/chat', [ChatController::class, 'chat'])->name('chatgpt');

// home page
Route::get('/', [HomeController::class, 'index'])->name('/');
Route::get('/search',[HomeController::class, 'search'])->name('search');

// cart
Route::get('cart',[OrderController::class,'index'])->name('get_my_cart') ;
Route::get('cart/{id}',[OrderController::class,'delete_from_cart'])->name('cart.delete') ;
Route::get('checkout',[OrderController::class,'show'])->name('checkout') ;
Route::post('checkout',[OrderController::class,'checkout'])->name('checkout.store') ;
Route::get('payment',[OrderController::class,'payment'])->name('payment') ;

// Route::get('books/all',[OrderController::class,'index'])->name('books') ;
Route::controller(StripePaymentController::class)->group(function(){
    // Route::get('stripe', 'stripe');
    Route::get('stripe', 'stripe')->name('stripe.post');
});
Route::get('/success', function () {
    // Your success page logic here
    return view('success');
})->name('success');

Route::get('/cancel', function () {
    // Your cancel page logic here
    return view('cancel');
})->name('cancel');


//Books
Route::get('books/all',[BookController::class,'index'])->name('books') ;
Route::get('/books/download/count/{id}', [BookController::class,'downloadBook'])->name('downloadBook')->middleware('auth');

Route::get('books/show/{book}',[BookController::class,'show'])->name('books.show')->middleware('auth');
Route::get('books/cart/{book}',[BookController::class,'add_cart'])->name('books.cart')->middleware('auth');

//Book Download
Route::get('books/DownloadShow/{download}',[BookController::class,'downloadShow'])->name('books.download')->middleware('auth') ;
//createBooks
Route::get('books/create', [BookController::class, 'create'])->name('books.create')->middleware('auth');
Route::post('/books/store', [BookController::class, 'store'])->name('books.store')->middleware('auth');
//Saved Book
Route::post('book/saved/{book}', [BookController::class, 'savedToggle'])->name('book.saved')->middleware('auth');
Route::get('/book/saved', [ BookController::class, 'ShowBestBooks'])->name('bestBooks')->middleware('auth');
//reviews book
Route::get('/book/rated', [UserProfileController::class, 'Show'])->name('Books.rated')->middleware('auth');
//Rating Book
Route::post('books/stares/{id}',[BookController::class, 'reviewStore'])->name('book.review.store');
//Author
Route::get('/authors',[AuthorController::class,'index'])->name('authors');
Route::get('/authors/{author}',[AuthorController::class,'show'])->name('authors.show')->middleware('auth');
Route::post('/authors',[AuthorController::class,'store'])->name('store.author')->middleware('auth');
//Rating Author
Route::post('authors/stares/{id}', [AuthorController::class, 'reviewStore'])->name('author.review.store')->middleware('auth');
//Category
Route::get('/category',[CategoryController::class,'index'])->name('category');
Route::get('/categories/{category}',[CategoryController::class,'categoryBooks'])->name('categoryBooks')->middleware('auth');
//aboutUs
Route::get('/aboutUS',[ContactsController::class,'about'])->name('about_us');
//contactUs
Route::get('/contactUS',[ContactsController::class,'contact'])->name('contact_us')->middleware('auth');
Route::post('/contactUS',[ContactsController::class,'storeContact'])->name('StoreContact_us');
//user profile
Route::get('profile', [UserProfileController::class, 'index'])->name('profile')->middleware('auth');
Route::get('setting', [UserProfileController::class, 'setting'])->name('setting')->middleware('auth');
Route::put('/profile',[UserProfileController::class ,'update'])->name('profile.update')->middleware('auth');
// Route::get('profile/password/{id}', [UserProfileController::class, 'checkPasswrd'])->name('checkPasswrd');
Route::post('profile/password/{id}', [UserProfileController::class, 'changePassword'])->name('changePassword')->middleware('auth');
Route::put('/user/update-password', [UserProfileController::class, 'updatePassword'])->name('user.updatePassword')->middleware('auth');


// Route::put('/profile',[UserProfileController::class ,'update'])->name('profile.update');
//pages
Route::get('pages/{slug}', [PageController::class, 'show'])->name('page.show');
//lang
Route::get('lang/{lang}', [LanguagesController::class, 'change'])->name('changeLang');
//search
Route::get('/', [HomeController::class, 'searchpage'])->name('searchpage');
Route::get('/search', [HomeController::class, 'search'])->name('search')->middleware('auth');
Route::get('/member/{id}', [HomeController::class, 'viewbook'])->name('viewbook')->middleware('auth');
Route::post('/find', [HomeController::class, 'find'])->name('find')->middleware('auth');
