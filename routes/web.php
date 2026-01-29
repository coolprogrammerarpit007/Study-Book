<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\BookController;
use App\Models\Book;

Route::get('/', function () {
    return view('welcome');
});


Route::view('/books/create','book.create');
Route::post('/books',[BookController::class,'store']);
Route::get('/books/{book}/pdf',[PdfController::class,'generate']);
