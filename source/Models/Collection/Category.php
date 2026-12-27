<?php
namespace Source\Models\Collection;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Capsule\Manager as Capsule;

class Category extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name'
    ];

    public function insert(): bool
    {

        Capsule::connection()->transaction(function () {

            Category::create([
                'name' => $this->name
            ]);

        });

        return true;

    }

    public function books()
    {
        return $this->hasMany(Book::class, 'id_category');
    }

}