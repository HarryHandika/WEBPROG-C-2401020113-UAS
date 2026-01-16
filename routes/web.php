<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\AccountController;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;

Route::get('/', function () {
    $booksCount = Book::count();
    $membersCount = User::count();
    $activeBorrows = Borrow::whereNull('returned_at')->count();
    $recentBooks = Book::latest()->limit(5)->get();
    return view('welcome', compact('booksCount','membersCount','activeBorrows','recentBooks'));
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', function(){
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Books
Route::get('/books', [BookController::class,'index'])->name('books.index');
Route::get('/books/create', [BookController::class,'create'])->name('books.create');
Route::post('/books', [BookController::class,'store'])->name('books.store');
Route::get('/books/{book}/edit', [BookController::class,'edit'])->name('books.edit');
Route::put('/books/{book}', [BookController::class,'update'])->name('books.update');
Route::delete('/books/{book}', [BookController::class,'destroy'])->name('books.destroy');

Route::post('/books/{book}/borrow', [BorrowController::class,'borrow'])->name('books.borrow');

// Borrows
Route::get('/borrows', [BorrowController::class,'index'])->name('borrows.index');
Route::post('/borrows/{borrow}/return', [BorrowController::class,'return'])->name('borrows.return');

// Account
Route::get('/account', [AccountController::class,'profile'])->name('account.profile');
Route::get('/account/edit', [AccountController::class,'edit'])->name('account.edit');
Route::post('/account', [AccountController::class,'update'])->name('account.update');
Route::delete('/account', [AccountController::class,'destroy'])->name('account.destroy');
