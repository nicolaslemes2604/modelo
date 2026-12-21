<?php
namespace Source\WebService;

use Source\Models\Collection\Book;
use Source\Models\Author;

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
        if (!isset($data) || empty($data)) {
            $this->call(500, "internal_server_error", "Erro ao adicionar livro", "error")->back();
            return;
        }

        $book = new Book();

        if (!$book->createBook($data)) {
            $this->call(500, "internal_server_error", "Erro ao criar livro", "error")->back();
            return;
        }


        $this->call(201, "created", "Livro criado com sucesso", "success")
            ->back();

    }

    public function updateBook($id)
    {
        // Implement the logic to update a book by ID
    }

    public function deleteBook()
    {
        // Implement the logic to delete a book
    }
}