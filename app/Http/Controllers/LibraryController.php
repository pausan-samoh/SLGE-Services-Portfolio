<?php

namespace App\Http\Controllers;

use App\Models\AerisBook;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    private function isExec(): bool { return Auth::guard('executive')->check(); }
    private function exec() { return Auth::guard('executive')->user(); }

    // ── Browse / manage books ─────────────────────────────────────────────
    public function index(Request $request)
    {
        $search = $request->input('q');
        $books = AerisBook::with('activeBorrowings')
            ->when($search, fn($q) => $q->where('title', 'like', "%$search%")
                ->orWhere('author', 'like', "%$search%")
                ->orWhere('isbn', 'like', "%$search%"))
            ->orderBy('title')
            ->paginate(20);

        $isExec = $this->isExec();

        // My active borrowings
        $myBorrowings = [];
        if (!$isExec) {
            $myBorrowings = Borrowing::with('book')
                ->where('student_abroad_id', Auth::guard('web')->user()->StudentID)
                ->orderBy('created_at', 'desc')->get();
        } elseif ($this->exec()->isAdmin()) {
            $myBorrowings = Borrowing::with('book', 'student', 'executive')
                ->where('status', 'active')
                ->orderBy('due_date')->get();
        }

        return view('aeris.library.index', compact('books', 'isExec', 'myBorrowings', 'search'));
    }

    // ── Add book (admin) ──────────────────────────────────────────────────
    public function store(Request $request)
    {
        abort_unless($this->exec() && $this->exec()->isAdmin(), 403);

        $request->validate([
            'title'         => 'required|string|max:255',
            'author'        => 'nullable|string|max:255',
            'isbn'          => 'nullable|string|max:50',
            'category'      => 'nullable|string|max:100',
            'total_copies'  => 'required|integer|min:1',
        ]);

        AerisBook::create([
            ...$request->only('title', 'author', 'isbn', 'category'),
            'total_copies'     => $request->total_copies,
            'available_copies' => $request->total_copies,
        ]);

        return back()->with('success', 'Book added to library.');
    }

    // ── Borrow a book ─────────────────────────────────────────────────────
    public function borrow(Request $request, AerisBook $book)
    {
        if ($book->available_copies < 1) {
            return back()->with('error', 'No copies available.');
        }

        $request->validate(['due_date' => 'required|date|after:today']);

        $isExec = $this->isExec();
        $data = [
            'book_id'  => $book->id,
            'due_date' => $request->due_date,
            'status'   => 'active',
        ];

        if ($isExec) {
            $data['exec_id'] = $this->exec()->id;
        } else {
            $data['student_abroad_id'] = Auth::guard('web')->user()->StudentID;
        }

        Borrowing::create($data);
        $book->decrement('available_copies');

        return back()->with('success', "Borrowed: {$book->title}");
    }

    // ── Return a book ─────────────────────────────────────────────────────
    public function return(Borrowing $borrowing)
    {
        $borrowing->update(['status' => 'returned', 'return_date' => now()]);
        $borrowing->book->increment('available_copies');
        return back()->with('success', 'Book returned.');
    }

    // ── Delete book (admin) ───────────────────────────────────────────────
    public function destroy(AerisBook $book)
    {
        abort_unless($this->exec() && $this->exec()->isAdmin(), 403);
        $book->delete();
        return back()->with('success', 'Book removed.');
    }

    // ── My borrowing history ──────────────────────────────────────────────
    public function history()
    {
        $isExec = $this->isExec();
        $borrowings = $isExec
            ? Borrowing::with('book')->where('exec_id', $this->exec()->id)->orderBy('created_at','desc')->paginate(20)
            : Borrowing::with('book')->where('student_abroad_id', Auth::guard('web')->user()->StudentID)->orderBy('created_at','desc')->paginate(20);

        return view('aeris.library.history', compact('borrowings', 'isExec'));
    }
}
