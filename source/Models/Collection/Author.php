<?php

namespace Source\Models\Collection;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Source\Models\Collection\Book;

class Author extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name'
    ];

    public function books()
    {
        return $this->belongsToMany(
            Book::class,
            'book_authors',
            'id_book',
            'id_author'
        );
    }

}