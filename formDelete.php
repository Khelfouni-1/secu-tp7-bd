
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
</head>

<body>

<h1>Supprimer une personne</h1>

<!-- TP7 exercice 15, page 40 -->
<!-- On transmet l'identifiant à deletePerson.php -->

<form action="deletePerson.php" method="POST">

    <label for="form_id">ID de la personne :</label>

    <input
        type="number"
        name="valId"
        id="form_id"
        required
    >

    <br><br>

    <button type="submit">Supprimer</button>

</form>

<a href="index.php">Accueil</a>

</body>
</html>
