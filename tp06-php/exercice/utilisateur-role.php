<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) exit('Identifiant invalide.');

$stmt = $pdo->prepare("SELECT id, username, role FROM utilisateurs WHERE id = :id");
$stmt->execute(['id' => $id]);
$utilisateur = $stmt->fetch();
if (!$utilisateur) exit('Utilisateur introuvable.');

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveauRole = $_POST['role'] ?? '';
    if (!in_array($nouveauRole, ['admin', 'user'], true)) {
        $erreur = 'Rôle invalide.';
    } elseif ((int)$utilisateur['id'] === (int)$_SESSION['user_id'] && $nouveauRole !== 'admin') {
        $erreur = 'Vous ne pouvez pas retirer votre propre rôle administrateur.';
    } else {
        if ($utilisateur['role'] === 'admin' && $nouveauRole === 'user') {
            $nb = (int)$pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'admin' AND actif = 1")->fetchColumn();
            if ($nb <= 1) $erreur = 'Impossible : il doit rester au moins un administrateur actif.';
        }
        if ($erreur === '') {
            $stmt = $pdo->prepare("UPDATE utilisateurs SET role = :role WHERE id = :id");
            $stmt->execute(['role' => $nouveauRole, 'id' => $id]);
            $utilisateur['role'] = $nouveauRole;
            $succes = 'Rôle mis à jour.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Modifier le rôle</title><link rel="stylesheet" href="css/style.css"></head>
<body><main class="container narrow">
<h1>Modifier le rôle de <?= e($utilisateur['username']) ?></h1><p><a href="utilisateurs.php">Retour à la liste</a></p>
<?php if ($erreur): ?><p class="message error"><?= e($erreur) ?></p><?php endif; ?>
<?php if ($succes): ?><p class="message success"><?= e($succes) ?></p><?php endif; ?>
<form method="POST"><label for="role">Nouveau rôle</label>
<select id="role" name="role">
<option value="user" <?= $utilisateur['role'] === 'user' ? 'selected' : '' ?>>user</option>
<option value="admin" <?= $utilisateur['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
</select><button type="submit">Enregistrer</button></form>
</main></body></html>
