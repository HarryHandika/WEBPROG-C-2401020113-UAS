<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function borrow(Book $book)
    {
        $user = Auth::user();

        if ($book->availableCopies() <= 0) {
            return back()->withErrors(['book' => 'No copies available']);
        }

        $borrow = Borrow::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => Carbon::now(),
            'due_at' => Carbon::now()->addWeeks(2),
        ]);

        return redirect()->route('account.profile');
    }

    public function return(Borrow $borrow)
    {
        $user = Auth::user();
        if (!$user->isManager() && $borrow->user_id !== $user->id) abort(403);

        $borrow->update(['returned_at' => Carbon::now()]);
        return back();
    }

    public function index()
    {
        $user = Auth::user();
        $borrows = $user->isManager() ? Borrow::with('user','book')->get() : $user->borrows()->with('book')->get();
        return view('borrows.index', compact('borrows'));
    }
}
