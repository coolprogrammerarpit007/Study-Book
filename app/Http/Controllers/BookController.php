<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\HtmlCleaner;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Show create form
     */
    public function create()
    {
        return view('book.create');
    }

    /**
     * Store book content
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content_html' => 'required|string',
        ]);

        $book = Book::create([
            'title' => $request->title,
            'content_html' => HtmlCleaner::clean($request->content_html),
        ]);

        // Redirect to PDF generation endpoint
        return redirect("/books/{$book->id}/pdf");
    }
}
