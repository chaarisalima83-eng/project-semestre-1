<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';

$stmt = $pdo->query("SELECT id, username, role, actif, created_at FROM utilisateurs ORDER BY username");
$utilisateurs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gestion des utilisateurs</title><link rel="stylesheet" href="css/style.css"></head>
<body><main class="container">
<h1>Gestion des utilisateurs</h1>
<nav class="actions">
<a class="button" href="utilisateur-creer.php">Créer un utilisateur</a>
<a class="button secondary" href="dashboard.php">Tableau de bord</a>
</nav>
<div class="table-wrap"><table>
<thead><tr><th>ID</th><th>Nom d'utilisateur</th><th>Rôle</th><th>Statut</th><th>Créé le</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($utilisateurs as $u): ?>
<tr>
<td><?= (int)$u['id'] ?></td><td><?= e($u['username']) ?></td><td><?= e($u['role']) ?></td>
<td><?= (int)$u['actif'] === 1 ? 'Actif' : 'Inactif' ?></td><td><?= e($u['created_at']) ?></td>
<td class="nowrap">
<a href="utilisateur-role.php?id=<?= (int)$u['id'] ?>">Rôle</a> |
<a href="utilisateur-statut.php?id=<?= (int)$u['id'] ?>">Statut</a> |
<a href="utilisateur-supprimer.php?id=<?= (int)$u['id'] ?>">Supprimer</a>
</td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
</main></body></html>
