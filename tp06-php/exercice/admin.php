<?php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
    <h1>Espace administrateur</h1>
    <p>Cette page est réservée aux administrateurs.</p>
    <nav class="actions">
        <a class="button" href="utilisateurs.php">Gérer les utilisateurs</a>
        <a class="button" href="etudiants.php">Gérer les étudiants</a>
        <a class="button secondary" href="dashboard.php">Retour au tableau de bord</a>
    </nav>
</main>
</body>
</html>
