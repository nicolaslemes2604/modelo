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
            return $query->where('name', 'LIKE', "%$name%");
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

        $name = $data['name'] ?? null;
        $isAdmin = $this->isAdmin();
        if (!$name || !$isAdmin) {
            $this->call(500, "internal_server_error", "Erro ao adicionar categoria", "error")->back();
            return;
        }

        $category = new Category();
        $category->fill($data);

        if (!$category->insert()) {
            $this->call(500, "internal_server_error", "Erro ao criar categoria", "error")->back();
            return;
        }


        $this->call(201, "created", "Categoria criada com sucesso", "success")
            ->back();

    }

    public function updateCategory(array $data)
    {
        $id = $data['id'] ?? null;
        $isAdmin = $this->isAdmin();

        if (!$id || !$isAdmin) {
            $this->call(403, "forbidden", "Operação inválida", "error")->back();
            return;
        }

        $allowed = [
            "name",
        ];

        $fields = $this->validateAllowed($data, $allowed);

        if (empty($fields)) {
            $this->call(400, "bad_request", "Nenhum campo para atualizar", "error")->back();
            return;
        }

        $category = Category::find($id);

        if (!$category) {
            $this->call(500, "internal_server_error", $category->getErrorMessage(), "error")->back();
            return;
        }

        unset($data['id']);
        $result = $category->update($fields);

        if (!$result) {
            $this->call(500, "internal_server_error", $category->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(200, "success", "Salvo com sucesso", "success")
            ->back();
    }

    public function deleteCategory(array $data): void
    {
        $id = $data['id'] ?? null;
        $isAdmin = $this->isAdmin();

        if (!$isAdmin || !$id) {
            $this->call(403, "forbidden", "Você não tem permissão para essa operação", "error")->back();
            return;
        }

        $category = Category::where('id', $id)->first();
        if (!$category) {
            $this->call(500, "internal_server_error", $category->getErrorMessage(), "error")->back();
            return;
        }
        $result = $category->delete();
        if (!$result) {
            $this->call(500, "internal_server_error", $category->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(200, "success", "Categoria excluída com sucesso", "success")
            ->back();
    }
}