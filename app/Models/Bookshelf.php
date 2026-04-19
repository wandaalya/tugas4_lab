<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Book;

class Bookshelf extends Model
{
    protected $table = 'bookshelfs';

    public function books()
{
    return $this->hasMany(Book::class);
}
}
