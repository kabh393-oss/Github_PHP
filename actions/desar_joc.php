<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titol = $_POST['titol'];
    $preu = $_POST['preu'];

    $sql = "INSERT INTO videojoc (titol, preu) VALUES (:titol, :preu)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'titol' => $titol,
        'preu' => $preu
    ]);
}

header('Location: ../views/llista.php');
exit;