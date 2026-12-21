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

    public function createBook(array $data): bool
    {
        if (empty($data)) {
            return false;
        }
        $category = Categories::find((int) ($data['id_category'] ?? 0));

        Capsule::connection()->transaction(function () use ($data, $category) {

            $book = Book::create([
                'title' => $data['title'],
                'isbn' => $data['isbn'],
                'synopsis' => $data['synopsis'],
                'publisher' => $data['publisher'],
                'publication_year' => $data['publication_year'],
                'edition' => $data['edition']
            ]);

            $book->category()->associate($category);
            $book->authors()->sync($data['authors']);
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