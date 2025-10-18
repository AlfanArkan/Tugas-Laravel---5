<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * Menampilkan semua data author
     */
    public function index()
    {
        return response()->json(Author::all(), 200);
    }

    /**
     * Menyimpan data author baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|string',
            'bio' => 'nullable|string'
        ]);

        $author = Author::create($request->all());
        return response()->json($author, 201);
    }

    /**
     * Menampilkan 1 data author berdasarkan ID
     */
    public function show($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Author not found'], 404);
        }

        return response()->json($author, 200);
    }

    /**
     * Mengupdate data author
     */
    public function update(Request $request, $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Author not found'], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'photo' => 'nullable|string',
            'bio' => 'nullable|string'
        ]);

        $author->update($request->all());
        return response()->json($author, 200);
    }

    /**
     * Menghapus data author
     */
    public function destroy($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Author not found'], 404);
        }

        $author->delete();
        return response()->json(['message' => 'Author deleted successfully'], 200);
    }
}
