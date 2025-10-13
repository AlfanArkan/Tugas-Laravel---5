<?php

namespace App\Models;

class Author
{
    public static function getAll()
    {
        return [
            ['id' => 1, 'name' => 'J.K. Rowling'],
            ['id' => 2, 'name' => 'George R.R. Martin'],
            ['id' => 3, 'name' => 'Isaac Asimov'],
            ['id' => 4, 'name' => 'Agatha Christie'],
            ['id' => 5, 'name' => 'Dan Brown'],
        ];
    }
}
