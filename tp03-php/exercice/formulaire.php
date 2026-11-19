<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
<label>Nom :</label>
<input type="text" name="nom"><br>
<label>Prénom :</label>
<input type="text" name="prenom"><br>
<label>Âge :</label>
<input type="number" name="age"><br>
<label>Formation :</label>
<input type="text" name="formation"><br>
<button type="submit">Envoyer</button>
</form>
<?php
if (isset($_post['nom']) && isset($_POST['prenom'])) {
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
echo "Nom : " . $nom. "<br>";
echo "preNom : " . $prenom;
}else{
    echo "veuillez remplir le formulaire";
}
?>
</body>
</html>

