<?php

function obtenirTotsElsDevs($pdo) {
    $sql = "SELECT * FROM desenvolupador";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertarDev($pdo, $nom, $pais) {
    $sql = "INSERT INTO desenvolupador (nom, pais) VALUES (:nom, :pais)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'nom' => $nom,
        'pais' => $pais
    ]);
}

function esborrarDev($pdo, $id) {
    $sql = "DELETE FROM desenvolupador WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute(['id' => $id]);
}

?>