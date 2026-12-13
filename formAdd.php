
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
</head>

<body>

<h1>Ajouter une personne</h1>

<!-- TP7 exercice 13, page 32 -->
<!-- Les données seront envoyées à addPerson.php par POST -->

<form action="addPerson.php" method="POST">

    <label for="form_nom">Nom :</label>

    <input
        type="text"
        name="valNom"
        id="form_nom"
        required
    >

    <br><br>

    <label for="form_prenom">Prénom :</label>

    <input
        type="text"
        name="valPrenom"
        id="form_prenom"
        required
    >

    <br><br>

    <label for="form_points">Points :</label>

    <input
        type="number"
        name="valPoints"
        id="form_points"
        step="any"
        required
    >

    <br><br>

    <button type="submit">Ajouter</button>

</form>

<a href="index.php">Accueil</a>

</body>
</html>
