<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Bookshelf;
use App\Models\LoanDetail;

class Book extends Model
{
    protected $fillable = [
    'title', 'author', 'year', 'publisher', 'city',
    'bookshelf_id', 'category_id'
];

public function bookshelf()
{
    return $this->belongsTo(Bookshelf::class);
}
public function category()
{
    return $this->belongsTo(Category::class);
}
public function loanDetails()
{
    return $this->hasMany(LoanDetail::class);
}
}