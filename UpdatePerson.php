
<?php

// Cours chapitre 5, slides 80-82
require_once "db.php";

// TP7 exercice 14 : récupération des données POST

$id = $_POST["valId"];
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Cours chapitre 5, slides 95-99
// UPDATE permet de modifier les informations d'une ligne

$sql = "UPDATE person
        SET nom = :nom,
            prenom = :prenom,
            points = :points
        WHERE id = :id";

// Préparation de la requête

$stmt = $pdo->prepare($sql);

// Exécution avec les valeurs récupérées

$stmt->execute([
    ":nom" => $nom,
    ":prenom" => $prenom,
    ":points" => $points,
    ":id" => $id
]);

// TP7 page 37 : redirection vers la page de consultation

header("Location: persons.php");

exit;

?>
