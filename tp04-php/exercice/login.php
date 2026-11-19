<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <form method="POST">
        <label>Nom d'utilisateur :</label>
        <input type="text" name="username"> <br>
        <label>Mot de passe :</label>
        <input type="password" name="password"> <br>
        <button type="submit">Se connecter</button>
    </form>
    <?php
    $usernameCorrect = "admin";
    $passwordCorrect = "123456";
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $_SESSION['username'] = $usernameCorrect;
    $_SESSION['connecte'] = true;
    echo "Bienvenue". $_SESSION['username'];
    if ($username === $usernameCorrect &&
        $password === $passwordCorrect) {
        echo "Connexion réussie.";
    } else {
        echo "<br> Identifiants incorrects.";
    }
    ?>
</body>
</html>