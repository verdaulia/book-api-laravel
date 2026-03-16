<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Resources\BookResource;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return BookResource::collection($books);
    }

    public function show(Book $book)
    {
        return new BookResource(true, 'Book found', $book);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer|between:0,2023'
        ]);

        if ($validator->fails()) {
            return new BookResource(false, 'Validation failed', $validator->errors());
        }

        $book = Book::create($request->all());
        return new BookResource(true, 'Book created successfully', $book);
    }

    public function update(Request $request, Book $book)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'author' => 'string|max:255',
            'publisher' => 'string|max:255',
            'year' => 'integer|between:0,2023'
        ]);

        if ($validator->fails()) {
            return new BookResource(false, 'Validation failed', $validator->errors());
        }

        $book->update($request->all());
        return new BookResource(true, 'Book updated successfully', $book);
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return new BookResource(true, 'Book deleted successfully', null);
    }
}
