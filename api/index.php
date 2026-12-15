<?php

ob_start();

require __DIR__ . "/../vendor/autoload.php";
Source\Core\Eloquent::boot();

// os headers abaixo são necessários para permitir o acesso a API por clientes externos ao domínio
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header('Access-Control-Allow-Credentials: true'); // Permitir credenciais

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

use CoffeeCode\Router\Router;

$route = new Router("http://localhost/virtus/api", ":");

$route->namespace("Source\WebService");

/* USERS */

$route->group("/users");

$route->post("/login", "Users:login");

//http://localhost/virtus/api/users/
$route->get("/", "Users:listUsers");
//http://localhost/virtus/api/users/id/38
$route->get("/id/{id}", "Users:listUserById");
$route->get("/id/", "Users:listUserById");
//http://localhost/virtus/api/users/add
$route->post("/add", "Users:createUser");
//http://localhost/virtus/api/users/update/id/38
$route->put("/update/id/{id}", "Users:updateUser");
//http://localhost/virtus/api/users/delete/id/38
$route->delete("/delete/id/{id}", "Users:deleteUser");

$route->group("null");

$route->dispatch();

/** ERROR REDIRECT */
if ($route->error()) {
    header('Content-Type: application/json; charset=UTF-8');
    http_response_code(404);

    echo json_encode([
        "code" => 404,
        "status" => "not_found",
        "message" => "URL não encontrada"
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

}

ob_end_flush();