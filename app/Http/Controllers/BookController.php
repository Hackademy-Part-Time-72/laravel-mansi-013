<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookStoreRequest;
use App\Mail\SendMail;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookController extends Controller
{
    public function index()
    {
        // $books = [
        //     ['name' => 'Libro Nuovo', 'pages' => 100, 'year' => 2026],
        //     ['name' => 'Libro Medio', 'pages' => 1100, 'year' => 2024],
        //     ['name' => 'Libro Vecchio', 'pages' => 200, 'year' => 2022],
        // ];

        //$books = Book::all();
        if (isset(auth()->user()->id)) {
            $books = Book::where('user_id', '=', auth()->user()->id)->get();
        } else {
            $books = Book::all();
        }
        return view('welcome', ['books' => $books]);
    }

    public function create()
    {

        $authors = Author::all();
        $categories = Category::all();
        return view('create', compact('authors', 'categories'));
    }

    public function show(Book $book)
    {

        return view('show', compact('book'));
    }
    public function edit(Book $book)
    {
        $authors = Author::all();
        $categories = Category::all();
        return view('edit', compact('book', 'authors', 'categories'));
    }
    public function store(BookStoreRequest $request)
    {
        $image = '';
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('/images', 'public');
        }

        $book = Book::create([
            'name' => $request->name,
            'pages' => $request->input('pages'),
            'year' => $request->year,
            'image' => $image,
            'user_id' => auth()->user()->id,
            'author_id' => $request->author_id
        ]);

        $book->categories()->attach($request->categories);


        //Mail::to('ciao@email.it')->send(new SendMail($book));

        return redirect()
            ->route('books.index')
            ->with('success', 'Complimenti! Libro creato con successo!');
    }

    public function update(BookStoreRequest $request, Book $book)
    {
        $image = $book->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('/images', 'public');
        }

        $book->update([
            'name' => $request->name,
            'pages' => $request->input('pages'),
            'year' => $request->year,
            'image' => $image,
            'user_id' => auth()->user()->id,
            'author_id' => $request->author_id
        ]);

        $book->categories()->detach();
        $book->categories()->attach($request->categories);


        //Mail::to('ciao@email.it')->send(new SendMail($book));

        return redirect()
            ->route('books.index')
            ->with('success', 'Complimenti! Libro creato con successo!');
    }
}
