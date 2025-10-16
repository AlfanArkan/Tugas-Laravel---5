<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    // 🔹 Menampilkan semua data genre
    public function index()
    {
        return response()->json(Genre::all());
    }

    // 🔹 Menambah data genre
    public function store(Request $request)
    {
        $genre = Genre::create($request->all());
        return response()->json($genre, 201);
    }
}
