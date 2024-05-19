<?php

use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\RatingController;
use App\Http\Controllers\Admin\ContactContorller;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminProfileContorller;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group. Now create something great!
|
*/
Route::get('admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::get('/admin/register', [AdminAuthController::class, 'showRegistrationForm'])->name('admin.register.form');
Route::post('/admin/register', [AdminAuthController::class, 'register'])->name('admin.register.submit');


Route::group(['middleware' => 'auth:admin'], function () {
    Route::get('/admin',[DashboardController::class,'index'])->name('admin');
    Route::get('/admin/profile/{id}',[AdminProfileContorller::class,'show'])->name('admin.profile');
    // Edite\Admin data
    Route::get('admin/user',[UserController::class,'index'])->name('admin.user');
    Route::put('/admin/update-data',[UserController::class,'update'])->name('admin.user.update');
    Route::get('/admin/editUser/{id}',[UserController::class,'edit'])->name('admin.user.edit');
    Route::delete('admin/user/{user}', [UserController::class, 'destroy'])->name('admin.user.delete');
    Route::get('admin/category', [CategoryController::class, 'index'])->name('admin.categories.data');
    Route::get('admin/category/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::get('admin/category/{id}', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::post('admin/category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::post('admin/category/update/{id}', [CategoryController::class, 'update'])->name('admin.category.update');
    Route::delete('admin/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('admin/authors/create', [AuthorController::class, 'create'])->name('authors.admin.create');
    Route::post('admin/authors/store', [AuthorController::class, 'store'])->name('authors.admin.store');
    Route::delete('admin/authors/{author}', [AuthorController::class, 'destroy'])->name('categories.destroy');
    Route::get('admin/authors/create', [AuthorController::class, 'create'])->name('authors.admin.create');
    Route::get('admin/authors', [AuthorController::class, 'index'])->name('admin.authors');
    Route::post('admin/authors/store', [AuthorController::class, 'store'])->name('authors.admin.store');
    Route::get('admin/authors/{id}', [AuthorController::class, 'edit'])->name('authors.admin.edit');
    Route::put('admin/authors/update/{id}', [AuthorController::class, 'update'])->name('authors.admin.update');
    Route::delete('admin/authors/{author}', [AuthorController::class, 'destroy'])->name('author.admin.destroy');
    Route::patch('admin/authors/{author}/update-status', [AuthorController::class, 'updateStatus'])->name('author.admin.updateStatus');
    Route::get('admin/book', [BookController::class, 'index'])->name('admin.book');
    Route::get('admin/book/data', [BookController::class, 'show'])->name('admin.book.data');
    Route::post('admin/book/store', [BookController::class, 'store'])->name('admin.book.store');
    Route::patch('admin/book/{book}/update-status', [BookController::class, 'updateStatus'])->name('book.admin.updateStatus');
    Route::get('admin/{id}', [BookController::class, 'edit'])->name('admin.book.edit');
    Route::put('admin/book/update/{id}', [BookController::class, 'update'])->name('admin.book.update');
    Route::delete('admin/book/{id}', [BookController::class, 'destroy'])->name('admin.book.destroy');
    Route::get('admin/rate/data',[RatingController::class,'show'])->name('admin.rate.data');
    Route::patch('admin/rate/{rate}/update-status', [RatingController::class, 'updateStatus'])->name('rate.admin.updateStatus');
    Route::delete('admin/rate/delete/{id}', [RatingController::class, 'destroy'])->name('rate.admin.delete');
    Route::get('admin/contact/us',[ContactsController::class,'ShowContact'])->name('ShowContact_us');
    Route::delete('admin/contactUS/{id}',[ContactContorller::class,'destroy'])->name('contact.delete');
    //advertisement
    Route::get('/smart-ad-manager',[AdminAuthController::class,'ads'])->name('smart');
    //Pages
    Route::get('admin/pages/create', [PageController::class, 'create'])->name('admin.pages.create');
    Route::get('admin/pages/data', [PageController::class, 'dataPages'])->name('admin.pagesData');
    Route::get('admin/pages/{slug}', [PageController::class, 'show'])->name('admin.show');
    Route::post('admin/pages/store', [PageController::class, 'store'])->name('admin.pages.store');
    Route::get('admin/editPages/{id}', [PageController::class, 'edit'])->name('admin.pages.edit');
    Route::put('admin/update/{id}', [PageController::class, 'update'])->name('admin.pages.update');
    Route::delete('admin/page/delete/{id}', [PageController::class, 'destroy'])->name('admin.pages.destroy');



});
