<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V2\BookController;
use App\Http\Controllers\API\V2\AuthorController;
use App\Http\Controllers\API\V2\CategoryController;
use App\Http\Controllers\API\Version1\Auth\AuthApiController;
use App\Http\Controllers\API\Version1\Book\CreateBookController;
use App\Http\Controllers\API\Version1\Author\CreateAuthorController;
use App\Http\Controllers\ChatController;


// Registration
// Route::post('/register', [AuthApiController::class, 'register']);
// // Login
// Route::post('/login', [AuthApiController::class, 'login']);
// //protected routes
// Route::middleware('auth:sanctum')->group(function () {
// //book routes
// Route::post('/books/store', [CreateBookController::class, 'store']);
// Route::get('/books', [CreateBookController::class, 'index']);
// Route::get('/books/{book}', [CreateBookController::class, 'show']);
// Route::post('book/saved/{id}', [CreateBookController::class, 'savedToggle']);
// Route::post('books/stares/{id}',[CreateBookController::class, 'reviewStore'])->name('review.store');
// Route::patch('book/{id}/update-status', [CreateBookController::class, 'updateStatus']);
// //author routes
// Route::get('/authors', [CreateAuthorController::class, 'index']);
// Route::post('/authors', [CreateAuthorController::class, 'store']);
// Route::get('/authors/{author}', [CreateAuthorController::class, 'show']);
// Route::patch('authors/{id}/update-status', [CreateAuthorController::class, 'updateStatus']);
// Route::post('authors/stares/{id}',[CreateAuthorController::class, 'reviewStore']);
// Route::delete('authors/{id}', [CreateAuthorController::class, 'destroy']);
// Route::put('author/{id}', [CreateAuthorController::class, 'update']);

// //category routes
// Route::get('/category',[CategoryController::class,'index']);
// Route::get('/category/{category}',[CategoryController::class,'show']);
// Route::post('category/store', [CategoryController::class, 'store']);
// Route::put('category/{id}', [CategoryController::class, 'update']);
// Route::delete('categories/{id}',[CategoryController::class, 'destroy']);
// //logout route
// Route::post('/logout', [AuthApiController::class, 'logout']);
// });
// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::post('/chat', [ChatController::class, 'chat'])->name('chatgpt');


Route::get('books', [BookController::class, 'index']);
Route::get('authors', [AuthorController::class, 'index']);
Route::get('categories', [CategoryController::class, 'index']);
