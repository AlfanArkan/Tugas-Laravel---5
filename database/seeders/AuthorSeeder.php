<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('authors')->insert([
            ['name' => 'J.R.R. Tolkien', 'nationality' => 'British', 'birth_year' => 1892],
            ['name' => 'George Orwell', 'nationality' => 'British', 'birth_year' => 1903],
            ['name' => 'Dan Brown', 'nationality' => 'American', 'birth_year' => 1964],
            ['name' => 'Harper Lee', 'nationality' => 'American', 'birth_year' => 1926],
            ['name' => 'Isaac Asimov', 'nationality' => 'American', 'birth_year' => 1920],
        ]);
    }
}
