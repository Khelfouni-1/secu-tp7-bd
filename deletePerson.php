
<?php

// Cours chapitre 5, slides 80-82
require_once "db.php";

// TP7 exercice 15
// Récupération de l'identifiant envoyé par POST

$id = $_POST["valId"];

// Cours chapitre 5, slides 100-102
// DELETE supprime la ligne correspondant à l'identifiant

$sql = "DELETE FROM person WHERE id = :id";

// Préparation de la requête

$stmt = $pdo->prepare($sql);

// Exécution

$stmt->execute([
    ":id" => $id
]);

// TP7 page 41 : redirection après suppression

header("Location: persons.php");

exit;

?>
