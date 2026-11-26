<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';

if (estConnecte()) {
    header('Location: dashboard.php');
    exit;
}

$erreur = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        $sql = "SELECT id, username, password_hash, role, actif
                FROM utilisateurs WHERE username = :username LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username]);
        $utilisateur = $stmt->fetch();

        if ($utilisateur && (int)$utilisateur['actif'] === 1
            && password_verify($password, $utilisateur['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['connecte'] = true;
            $_SESSION['user_id'] = (int)$utilisateur['id'];
            $_SESSION['username'] = $utilisateur['username'];
            $_SESSION['role'] = $utilisateur['role'];

            header('Location: dashboard.php');
            exit;
        }

        // Même message pour un compte inexistant, inactif ou un mauvais mot de passe.
        $erreur = 'Identifiants incorrects.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container narrow">
    <h1>Connexion</h1>
    <?php if ($erreur !== ''): ?><p class="message error"><?= e($erreur) ?></p><?php endif; ?>
    <form method="POST" action="connexion.php">
        <label for="username">Nom d'utilisateur</label>
        <input id="username" name="username" type="text" value="<?= e($username) ?>" required>

        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" required>

        <button type="submit">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
</main>
</body>
</html>
