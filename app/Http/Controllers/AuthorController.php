<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // 🔹 Menampilkan semua data author
    public function index()
    {
        return response()->json(Author::all());
    }

    // 🔹 Menambah data author
    public function store(Request $request)
    {
        $author = Author::create($request->all());
        return response()->json($author, 201);
    }
}
