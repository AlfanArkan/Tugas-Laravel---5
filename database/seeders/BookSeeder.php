<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            ['title' => 'The Hobbit', 'author' => 'J.R.R. Tolkien', 'year' => 1937, 'genre' => 'Fantasy'],
            ['title' => '1984', 'author' => 'George Orwell', 'year' => 1949, 'genre' => 'Dystopian'],
            ['title' => 'The Da Vinci Code', 'author' => 'Dan Brown', 'year' => 2003, 'genre' => 'Thriller'],
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'year' => 1960, 'genre' => 'Classic'],
            ['title' => 'Foundation', 'author' => 'Isaac Asimov', 'year' => 1951, 'genre' => 'Sci-Fi'],
        ]);
    }
}
