
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
</head>

<body>

<h1>Modifier une personne</h1>

<!-- TP7 exercice 14, page 36 -->
<!-- Formulaire envoyé à updatePerson.php en POST -->

<form action="updatePerson.php" method="POST">

    <label for="form_id">ID :</label>

    <input
        type="number"
        name="valId"
        id="form_id"
        required
    >

    <br><br>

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

    <button type="submit">Modifier</button>

</form>

<a href="index.php">Accueil</a>

</body>
</html>
