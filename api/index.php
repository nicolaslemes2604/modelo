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
$route = new Router("http://localhost/virtus/", ":");

$route->namespace("Source\Controllers");

$route->get("/login", "Auth:login");
$route->get("/home", "Auth:home");
$route->get("/adm/home", "Auth:admHome");

$route->namespace("Source\WebService");
$route->group("api/users");

$route->post("/login", "Users:login");
$route->get("/", "Users:listUsers");
$route->get("/id/{id}", "Users:listUserById");
$route->get("/id/", "Users:listUserById");
$route->post("/add", "Users:createUser");
$route->put("/update/id/{id}", "Users:updateUser");
$route->delete("/delete/id/{id}", "Users:deleteUser");

$route->group("api/books");

$route->get("/", "Books:listBooks");
$route->get("/{name}", "Books:listBooks");
$route->get("/id/{id}", "Books:listBookById");
$route->get("/id/", "Books:listBookById");
$route->post("/add", "Books:createBook");
$route->put("/id/{id}", "Books:updateBook");
$route->delete("/", "Books:deleteBook");

$route->group("api/categories");

$route->get("/", "Categories:listCategories");
$route->get("/{name}", "Categories:listCategoryById");
$route->get("/id/{id}", "Categories:listCategoryById");
$route->get("/id/", "Categories:listCategoryById");
$route->post("/add", "Categories:createCategory");
$route->put("/id/{id}", "Categories:updateCategory");
$route->delete("/", "Categories:deleteCategory");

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