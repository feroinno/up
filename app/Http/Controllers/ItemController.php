<?php
// app/Http/Controllers/ItemController.php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Publishing;
use App\Models\TypeOfBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function authors()
    {
        try {
            $authors = Author::orderBy('lastname')->get();
        } catch (\Exception $e) {
            $authors = collect();
        }

        return view('items.authors', compact('authors'));
    }

    public function books()
    {
        try {
            $books = Book::with(['author', 'publishing', 'type'])->get();
        } catch (\Exception $e) {
            $books = collect();
        }

        return view('items.books', compact('books'));
    }

    public function publishings()
    {
        try {
            $publishings = Publishing::orderBy('name')->get();
        } catch (\Exception $e) {
            $publishings = collect();
        }

        return view('items.publishings', compact('publishings'));
    }

    public function typesOfBooks()
    {
        try {
            $types = TypeOfBook::orderBy('name')->get();
        } catch (\Exception $e) {
            $types = collect();
        }

        return view('items.types-of-books', compact('types'));
    }
}
