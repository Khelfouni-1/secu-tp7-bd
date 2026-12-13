
<?php

// Cours chapitre 5, slides 80-82
// On récupère la connexion PDO

require_once "db.php";

// Cours chapitre 5, slides 83-84
// Construction et exécution de la requête SQL SELECT

$sql = "SELECT * FROM persons";

$result = $pdo->query($sql);

// Récupération des résultats sous forme de tableau associatif

$persons = $result->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Liste des personnes</h1>

<a href="index.php">Accueil</a>

<table border="1">

    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Points</th>
    </tr>

    <?php

    // Cours chapitre 5, slide 84
    // Parcours des données récupérées

    foreach ($persons as $person) {

    ?>

    <tr>

        <td>
            <?= htmlspecialchars($person["id"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($person["nom"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($person["prenom"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($person["points"]) ?>
        </td>

    </tr>

    <?php
    }
    ?>

</table>

</body>
</html>
