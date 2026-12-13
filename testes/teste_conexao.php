<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;port=3306;dbname=virtus;charset=utf8mb4",
        "root",
        "1234",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    echo "Conectou ao banco: " . $pdo->query("SELECT DATABASE()")->fetchColumn() . "<br>";

    $stmt = $pdo->query("SELECT * FROM users WHERE id_user_type = 1")->fetch(PDO::FETCH_ASSOC);
    $user_type = $pdo->query("SELECT ut.name FROM user_types as ut, users WHERE ut.id_user_type = $stmt[id_user_type]")->fetch(PDO::FETCH_ASSOC);
    echo $user_type['name'];
} catch (PDOException $e) {
    echo "Falhou: " . $e->getMessage();
}