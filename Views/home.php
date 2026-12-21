<?php
use Source\Models\ValueObjects\UserType;
use Source\Models\Collection\Book;

$book = new Book();

$books = $book->with(["authors", "category"])->get();


$user = $this->getUser();
if (!isset($user)) {
    header('Location: /virtus/login');
    exit();
} elseif ($user->id_user_type !== UserType::COMMON) {
    header('Location: /virtus/home');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="views/assets/css/style.css">
    <title>Seja bem-vindo</title>
</head>

<body>
    <p>Olá usuário
        <?= $user->name ?>!
    </p>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Título</th>
                <th scope="col">Autor</th>
                <th scope="col">Sinopse</th>
                <th scope="col">Categoria</th>
                <th scope="col">#</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr scope="row">
                    <td><?= htmlspecialchars($book->title); ?></td>
                    <td><?php
                    $authors = $book->authors->pluck('name')->implode(', ');
                    echo htmlspecialchars($authors);
                    ?></td>
                    <td class="synopsis"><?= htmlspecialchars($book->synopsis); ?></td>
                    <td><?= htmlspecialchars($book->category?->name ?? 'Sem categoria'); ?></td>
                    <td><button class="btn bg-success">Reservar</button></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="/virtus/views/assets/js/home.js" defer></script>
</body>

</html>