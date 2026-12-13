
<?php

// Cours chapitre 5, slides 80-82
require_once "db.php";

// TP7 exercice 13, page 33
// Récupération des données envoyées par le formulaire POST

$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Cours chapitre 5, insertion
// Construction de la requête INSERT

$sql = "INSERT INTO person (nom, prenom, points)
        VALUES (:nom, :prenom, :points)";

// Requête préparée PDO
$stmt = $pdo->prepare($sql);

// Exécution avec les valeurs reçues

$stmt->execute([
    ":nom" => $nom,
    ":prenom" => $prenom,
    ":points" => $points
]);

// TP7 page 33 : redirection vers la page d'affichage

header("Location: persons.php");

exit;

?>
