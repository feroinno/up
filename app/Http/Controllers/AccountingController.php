<?php
// app/Http/Controllers/AccountingController.php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookAction;
use App\Models\Reader;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function issuance()
    {
        $readers = Reader::with('group')->where('can_get_books', true)->get();
        $books = Book::with(['author', 'publishing', 'type'])->get();

        return view('accounting.issuance', compact('readers', 'books'));
    }

    public function return()
    {
        $activeIssuances = BookAction::with(['book', 'reader'])
            ->whereNull('return_date')
            ->get();

        return view('accounting.return', compact('activeIssuances'));
    }

    public function issueBooks(Request $request)
    {
        // В реальном приложении здесь будет сохранение в БД
        // $request->validate([
        //     'reader_id' => 'required|exists:readers,id',
        //     'book_ids' => 'required|array',
        //     'book_ids.*' => 'exists:books,id',
        // ]);

        // foreach ($request->book_ids as $bookId) {
        //     BookAction::create([
        //         'book_id' => $bookId,
        //         'reader_id' => $request->reader_id,
        //         'get_date' => now(),
        //         'count' => 1,
        //     ]);
        // }

        return redirect()->route('accounting.issuance')->with('success', 'Книги выданы (демо-режим)');
    }

    public function returnBooks(Request $request)
    {
        // В реальном приложении здесь будет обновление в БД
        // $request->validate([
        //     'action_ids' => 'required|array',
        //     'action_ids.*' => 'exists:books_actions,id',
        // ]);

        // BookAction::whereIn('id', $request->action_ids)
        //     ->update(['return_date' => now()]);

        return redirect()->route('accounting.return')->with('success', 'Книги возвращены (демо-режим)');
    }
}
