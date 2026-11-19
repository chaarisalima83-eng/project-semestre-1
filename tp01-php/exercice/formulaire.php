<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <form action="" method="get">
        <label for="nom">votre nom:</label>
        <input type="text" name="nom" id="nom">
        <button type="submit">envoyer</button>
    </form>
    <?php
    if (isset($_GET['nom'])) {
        $nom=$_GET['nom'];
        echo "<p>Bonjour $nom</p>";
    }
    ?>
</body>
</html>