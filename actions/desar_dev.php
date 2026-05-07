<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];

    $sql = "INSERT INTO desenvolupador (nom) VALUES (:nom)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'nom' => $nom
    ]);
}

header('Location: ../views/llista_devs.php');
exit;