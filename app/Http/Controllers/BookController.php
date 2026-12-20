<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Book::paginate(10);
    }

    /**
     * Menyimpan buku baru secara manual.
     */
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'external_id' => ['required', 'string', 'max:255', 'unique:books,external_id'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'first_publish_year' => ['nullable', 'integer', 'max:' . date('Y')],
        ]);

        $book = Book::create($data);

        return response()->json([
            'message' => '  Buku berhasil ditambahkan',
            'data' => $book,        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return response()->json([
            'data' => $book,
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //
    }
}
