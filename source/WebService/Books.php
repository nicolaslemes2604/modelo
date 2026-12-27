<?php
namespace Source\WebService;

use Source\Models\Collection\Book;

class Books extends Api
{
    public function listBooks(?array $data): void
    {
        $query = Book::query();
        $name = $data['name'] ?? null;

        $books = $query->when($name, function ($query, $name) {
            return $query->where('title', 'LIKE', "%$name%");
        })
            ->get();

        if ($books->isEmpty()) {
            $this->call(404, "Success", "Nenhum livro encontrado", "success")
                ->back($books->toArray());
            return;
        }

        $this->call(200, "Success", "Lista de livros", "success")
            ->back($books->toArray());
    }

    public function listBookById(array $data): void
    {
        $query = Book::query();
        $id = $data['id'] ?? null;

        $book = $query->when($id, function ($query, $id) {
            return $query->where('id', $id);
        })
            ->get();
        if ($book->isEmpty()) {
            $this->call(404, "Success", "Nenhum livro encontrado", "success")
                ->back($book->toArray());
            return;
        }

        $this->call(200, "Success", "Lista de livros", "success")
            ->back($book->toArray());
    }
    public function createBook(array $data)
    {
        $isAdmin = $this->isAdmin();
        $required = ['title', 'id_category', 'authors'];

        if (
            !isset($data) ||
            empty($data) ||
            !$this->validateRequired($data, $required) ||
            !$isAdmin
        ) {
            $this->call(500, "internal_server_error", "Erro ao adicionar livro", "error")->back();
            return;
        }

        if (Book::where('title', $data['title'])->exists()) {
            $this->call(500, "internal_server_error", "Livro já cadastrado", "error")->back();
            return;
        }

        $book = new Book();
        $book->fill($data);

        if (!$book->insert()) {
            $this->call(500, "internal_server_error", "Erro ao criar livro", "error")->back();
            return;
        }


        $this->call(201, "created", "Livro criado com sucesso", "success")
            ->back();

    }

    public function updateBook(array $data)
    {
        $id = $data['id'] ?? null;
        $isAdmin = $this->isAdmin();

        if (!$id || !$isAdmin) {
            $this->call(403, "forbidden", "Operação inválida", "error")->back();
            return;
        }

        $allowed = [
            "title",
            "isbn",
            "authors",
            "synopsis",
            "id_category",
            "publisher",
            "publication_year",
            "edition"
        ];

        $fields = $this->validateAllowed($data, $allowed);

        if (empty($fields)) {
            $this->call(400, "bad_request", "Nenhum campo para atualizar", "error")->back();
            return;
        }

        $book = Book::find($id);

        if (!$book) {
            $this->call(500, "internal_server_error", $book->getErrorMessage(), "error")->back();
            return;
        }

        unset($data['id']);
        $result = $book->update($fields);

        if (!$result) {
            $this->call(500, "internal_server_error", $book->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(200, "success", "Salvo com sucesso", "success")
            ->back();
    }

    public function deleteBook(array $data): void
    {
        $id = $data['id'] ?? null;
        $isAdmin = $this->isAdmin();

        if (!$isAdmin || !$id) {
            $this->call(403, "forbidden", "Você não tem permissão para essa operação", "error")->back();
            return;
        }

        $book = Book::where('id', $id)->first();
        if (!$book) {
            $this->call(500, "internal_server_error", $book->getErrorMessage(), "error")->back();
            return;
        }
        $result = $book->delete();
        if (!$result) {
            $this->call(500, "internal_server_error", $book->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(200, "success", "Livro excluído com sucesso", "success")
            ->back();
    }
}