<?php

namespace Source\Models;

use Illuminate\Database\Eloquent\Model;
use Source\Models\User;

class UserType extends Model
{
    public const ADMIN = 1;
    public const COMMON = 2;
    public $timestamps = false;

    public function users()
    {
        return $this->hasMany(User::class, 'user_type_id');
    }
}