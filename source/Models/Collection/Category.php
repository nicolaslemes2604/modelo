<?php
namespace Source\Models\Collection;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Capsule\Manager as Capsule;

class Category extends Model
{
    protected $fillable = [
        'name'
    ];

    public function createCategory(array $data): bool
    {
        if (empty($data)) {
            return false;
        }

        Capsule::connection()->transaction(function () use ($data) {

            Category::create([
                'name' => $data['name']
            ]);

        });

        return true;

    }

    public function books()
    {
        return $this->hasMany(Book::class, 'id_category');
    }

}