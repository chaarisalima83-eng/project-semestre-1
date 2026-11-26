<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';
protegerPage();

$stmt = $pdo->query("SELECT id, nom, prenom, email FROM etudiants ORDER BY nom, prenom");
$etudiants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
    <h1>Gestion des étudiants</h1>
    <nav class="actions">
        <a class="button" href="ajouter.php">Ajouter un étudiant</a>
        <a class="button secondary" href="dashboard.php">Tableau de bord</a>
        <a class="button secondary" href="deconnexion.php">Déconnexion</a>
    </nav>

    <?php if (!$etudiants): ?>
        <p>Aucun étudiant enregistré.</p>
    <?php else: ?>
    <div class="table-wrap">
    <table>
        <thead><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($etudiants as $etudiant): ?>
            <tr>
                <td><?= (int)$etudiant['id'] ?></td>
                <td><?= e($etudiant['nom']) ?></td>
                <td><?= e($etudiant['prenom']) ?></td>
                <td><?= e($etudiant['email']) ?></td>
                <td class="nowrap">
                    <a href="modifier.php?id=<?= (int)$etudiant['id'] ?>">Modifier</a> |
                    <a href="supprimer.php?id=<?= (int)$etudiant['id'] ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</main>
</body>
</html>
