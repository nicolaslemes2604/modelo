<?php

namespace Source\Core;

class Config
{
    public static function init(): void
    {
        define('CONF_DB_HOST', 'localhost');
        define('CONF_DB_NAME', 'virtus');
        define('CONF_DB_USER', 'root');
        define('CONF_DB_PASS', '1234');
    }
}