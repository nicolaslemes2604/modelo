<?php

namespace Source\Models\Collection;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Source\Models\Collection\Author;
use Illuminate\Database\Capsule\Manager as Capsule;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id_category',
        'title',
        'isbn',
        'publisher',
        'publication_year',
        'edition',
        'synopsis',
    ];

    public function insert(): bool
    {

        $category = Category::find((int) ($this->id_category ?? 0));

        Capsule::connection()->transaction(function () use ($category) {

            $book = Book::create([
                'title' => $this->title,
                'isbn' => $this->isbn,
                'publisher' => $this->publisher,
                'publication_year' => $this->publication_year,
                'edition' => $this->edition,
                'synopsis' => $this->synopsis
            ]);

            $book->category()->associate($category);
            $book->authors()->sync($this->authors);
            $book->save();

        });

        return true;

    }
    public function authors()
    {
        return $this->belongsToMany(
            Author::class,
            'book_authors',
            'id_book',
            'id_author'
        );
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category');
    }

}