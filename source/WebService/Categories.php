<?php
namespace Source\WebService;

use Source\Models\Collection\Category;

class Categories extends Api
{
    public function listCategories(?array $data): void
    {
        $query = Category::query();
        $name = $data['name'] ?? null;

        $categoriess = $query->when($name, function ($query, $name) {
            return $query->where('title', 'LIKE', "%$name%");
        })
            ->get();

        if ($categoriess->isEmpty()) {
            $this->call(404, "Success", "Nenhuma categoria encontrada", "success")
                ->back($categoriess->toArray());
            return;
        }

        $this->call(200, "Success", "Lista de categorias", "success")
            ->back($categoriess->toArray());
    }

    public function listCategoryById(array $data): void
    {
        $query = Category::query();
        $id = $data['id'] ?? null;

        $category = $query->when($id, function ($query, $id) {
            return $query->where('id', $id);
        })
            ->get();
        if ($category->isEmpty()) {
            $this->call(404, "Success", "Nenhuma categoria encontrada", "success")
                ->back($category->toArray());
            return;
        }

        $this->call(200, "Success", "Lista de categorias", "success")
            ->back($category->toArray());
    }
    public function createCategory(array $data)
    {
        if (!isset($data) || empty($data)) {
            $this->call(500, "internal_server_error", "Erro ao adicionar categoria", "error")->back();
            return;
        }

        $category = new Category();

        if (!$category->createCategory($data)) {
            $this->call(500, "internal_server_error", "Erro ao criar categoria", "error")->back();
            return;
        }


        $this->call(201, "created", "Categoria criada com sucesso", "success")
            ->back();

    }

    public function updateCategory($id)
    {
        // Implement the logic to update a book by ID
    }

    public function deleteCategory()
    {
        // Implement the logic to delete a book
    }
}