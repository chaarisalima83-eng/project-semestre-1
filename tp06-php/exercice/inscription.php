<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';

$erreurs = [];
$succes = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if ($username === '') {
        $erreurs[] = "Le nom d'utilisateur est obligatoire.";
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $erreurs[] = "Le nom d'utilisateur doit contenir entre 3 et 50 caractères.";
    }

    if (strlen($password) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($password !== $confirmation) {
        $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
    }

    if (!$erreurs) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE username = :username");
        $stmt->execute(['username' => $username]);

        if ((int)$stmt->fetchColumn() > 0) {
            $erreurs[] = "Ce nom d'utilisateur est déjà utilisé.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO utilisateurs (username, password_hash, role, actif)
                 VALUES (:username, :hash, 'user', 1)"
            );
            $stmt->execute(['username' => $username, 'hash' => $hash]);
            $succes = 'Compte créé. Vous pouvez vous connecter.';
            $username = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container narrow">
    <h1>Créer un compte</h1>
    <?php foreach ($erreurs as $erreur): ?><p class="message error"><?= e($erreur) ?></p><?php endforeach; ?>
    <?php if ($succes !== ''): ?><p class="message success"><?= e($succes) ?></p><?php endif; ?>
    <form method="POST" action="inscription.php">
        <label for="username">Nom d'utilisateur</label>
        <input id="username" name="username" type="text" value="<?= e($username) ?>" required>

        <label for="password">Mot de passe (8 caractères minimum)</label>
        <input id="password" name="password" type="password" required>

        <label for="confirmation">Confirmer le mot de passe</label>
        <input id="confirmation" name="confirmation" type="password" required>

        <button type="submit">S'inscrire</button>
    </form>
    <p><a href="connexion.php">Déjà un compte ? Se connecter</a></p>
</main>
</body>
</html>
