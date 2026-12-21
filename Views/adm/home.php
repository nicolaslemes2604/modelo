<?php
use Source\Models\ValueObjects\UserType;
use Source\Controllers\Auth;

$user = $this->getUser();
if (!isset($user)) {
    header('Location: /virtus/login');
    exit();
} elseif ($user->id_user_type !== UserType::ADMIN) {
    header('Location: /virtus/home');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seja bem-vindo</title>
</head>

<body>
    <p>Olá adm <?= $user->name ?>!</p>
</body>

</html>