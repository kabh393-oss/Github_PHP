<?php

function obtenirTotsElsJocs($pdo) {
    $sql = "SELECT * FROM videojoc";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenirJocPerId($pdo, $id) {
    $sql = "SELECT * FROM videojoc WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function insertarJoc($pdo, $titol, $preu) {
    $sql = "INSERT INTO videojoc (titol, preu) VALUES (:titol, :preu)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'titol' => $titol,
        'preu' => $preu
    ]);
}

function actualitzarJoc($pdo, $id, $titol, $preu) {
    $sql = "UPDATE videojoc SET titol = :titol, preu = :preu WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'id' => $id,
        'titol' => $titol,
        'preu' => $preu
    ]);
}

?>