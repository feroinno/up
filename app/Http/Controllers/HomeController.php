<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookAction;
use App\Models\Reader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        try {
            // Проверяем существование таблиц
            $tablesExist = $this->checkTablesExist();

            if (!$tablesExist) {
                return $this->showDemoData();
            }

            // Статистика для графиков
            $stats = [
                'total_books' => Book::count(),
                'total_readers' => Reader::count(),
                'issued_books' => BookAction::whereNull('return_date')->count(),
                'available_books' => $this->calculateAvailableBooks(),
            ];

            return view('home', compact('stats'));

        } catch (\Exception $e) {
            // Если есть ошибки, показываем демо-данные
            return $this->showDemoData();
        }
    }

    private function checkTablesExist()
    {
        try {
            // Проверяем существование основных таблиц
            DB::select('SELECT 1 FROM books LIMIT 1');
            DB::select('SELECT 1 FROM readers LIMIT 1');
            DB::select('SELECT 1 FROM books_actions LIMIT 1');
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function calculateAvailableBooks()
    {
        $totalBooks = Book::sum('count_of_items');
        $issuedBooks = BookAction::whereNull('return_date')->sum('count');
        return $totalBooks - $issuedBooks;
    }

    private function showDemoData()
    {
        $stats = [
            'total_books' => 1050,
            'total_readers' => 245,
            'issued_books' => 300,
            'available_books' => 750,
        ];

        return view('home', compact('stats'));
    }
}
