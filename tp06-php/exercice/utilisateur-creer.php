<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';

$erreurs = [];
$succes = '';
$username = '';
$role = 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (strlen($username) < 3 || strlen($username) > 50) $erreurs[] = "Le nom d'utilisateur doit contenir entre 3 et 50 caractères.";
    if (strlen($password) < 8) $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    if ($password !== $confirmation) $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
    if (!in_array($role, ['admin', 'user'], true)) $erreurs[] = 'Rôle invalide.';

    if (!$erreurs) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE username = :username");
        $stmt->execute(['username' => $username]);
        if ((int)$stmt->fetchColumn() > 0) {
            $erreurs[] = "Ce nom d'utilisateur est déjà utilisé.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password_hash, role, actif) VALUES (:username, :hash, :role, 1)");
            $stmt->execute(['username' => $username, 'hash' => $hash, 'role' => $role]);
            $succes = 'Utilisateur créé.';
            $username = '';
            $role = 'user';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Créer un utilisateur</title><link rel="stylesheet" href="css/style.css"></head>
<body><main class="container narrow">
<h1>Créer un utilisateur</h1><p><a href="utilisateurs.php">Retour à la liste</a></p>
<?php foreach ($erreurs as $erreur): ?><p class="message error"><?= e($erreur) ?></p><?php endforeach; ?>
<?php if ($succes): ?><p class="message success"><?= e($succes) ?></p><?php endif; ?>
<form method="POST">
<label for="username">Nom d'utilisateur</label><input id="username" name="username" value="<?= e($username) ?>" required>
<label for="password">Mot de passe</label><input id="password" name="password" type="password" required>
<label for="confirmation">Confirmation</label><input id="confirmation" name="confirmation" type="password" required>
<label for="role">Rôle</label>
<select id="role" name="role">
<option value="user" <?= $role === 'user' ? 'selected' : '' ?>>user</option>
<option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>admin</option>
</select>
<button type="submit">Créer</button>
</form></main></body></html>
