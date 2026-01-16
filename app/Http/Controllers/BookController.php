<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index']);
    }

    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        if (!Auth::user()->isManager()) abort(403);
        return view('books.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isManager()) abort(403);
        $data = $request->validate([
            'title' => 'required|string',
            'author' => 'nullable|string',
            'isbn' => 'nullable|string',
            'copies' => 'required|integer|min:1',
        ]);

        Book::create($data);
        return redirect()->route('books.index');
    }

    public function edit(Book $book)
    {
        if (!Auth::user()->isManager()) abort(403);
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        if (!Auth::user()->isManager()) abort(403);
        $data = $request->validate([
            'title' => 'required|string',
            'author' => 'nullable|string',
            'isbn' => 'nullable|string',
            'copies' => 'required|integer|min:1',
        ]);

        $book->update($data);
        return redirect()->route('books.index');
    }

    public function destroy(Book $book)
    {
        if (!Auth::user()->isManager()) abort(403);
        $book->delete();
        return redirect()->route('books.index');
    }
}
