<?php
require_once __DIR__ . '/auth.php';
$utilisateur = utilisateurCourant();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
    <h1>Tableau de bord</h1>
    <p>Bienvenue, <strong><?= e($utilisateur['username']) ?></strong>.</p>
    <p>Rôle : <span class="badge"><?= e($utilisateur['role']) ?></span></p>
    <nav class="actions">
        <a class="button" href="etudiants.php">Gestion des étudiants</a>
        <?php if (estAdmin()): ?>
            <a class="button" href="admin.php">Administration</a>
            <a class="button" href="utilisateurs.php">Gestion des utilisateurs</a>
        <?php endif; ?>
        <a class="button secondary" href="deconnexion.php">Se déconnecter</a>
    </nav>
</main>
</body>
</html>
