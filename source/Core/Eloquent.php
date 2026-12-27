<?php

namespace Source\Core;

use Illuminate\Database\Capsule\Manager as Capsule;
class Eloquent
{

    public static function boot(): void
    {
        $capsule = new Capsule;
        $capsule->addConnection([
            'driver' => 'mysql',
            'host' => CONF_DB_HOST,
            'database' => CONF_DB_NAME,
            'username' => CONF_DB_USER,
            'password' => CONF_DB_PASS,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ]);
        $capsule->setAsGlobal();
        $capsule->bootEloquent();
    }
}
?>