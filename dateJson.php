
<?php

// Cours chapitre 5, slides 80-84
// Connexion à la base et récupération des données

require_once "db.php";

// Lecture de toutes les personnes

$sql = "SELECT * FROM person";

$stmt = $pdo->query($sql);

$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// PHP transforme les données en JSON

header("Content-Type: application/json; charset=utf-8");

// Affichage des données JSON

echo json_encode(
    $persons,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

?>
