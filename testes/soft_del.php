<?php

use Source\Models\UserSoft;

require __DIR__ . '/../vendor/autoload.php';
\Source\Core\Eloquent::boot();

$user = UserSoft::where('email', 'nico@gmail.com')->first();

$user->delete();
var_dump(UserSoft::find($user->id));                          // null
var_dump(UserSoft::withTrashed()->find($user->id)->deleted_at); // data preenchida

$user->restore();
var_dump(UserSoft::find($user->id)->deleted_at);              // null