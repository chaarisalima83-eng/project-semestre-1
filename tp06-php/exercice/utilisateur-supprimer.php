<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) exit('Identifiant invalide.');

$stmt = $pdo->prepare("SELECT id, username, role, actif FROM utilisateurs WHERE id = :id");
$stmt->execute(['id' => $id]);
$utilisateur = $stmt->fetch();
if (!$utilisateur) exit('Utilisateur introuvable.');

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ((int)$utilisateur['id'] === (int)$_SESSION['user_id']) {
        $erreur = 'Vous ne pouvez pas supprimer votre propre compte.';
    } elseif ($utilisateur['role'] === 'admin' && (int)$utilisateur['actif'] === 1) {
        $nb = (int)$pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'admin' AND actif = 1")->fetchColumn();
        if ($nb <= 1) $erreur = 'Impossible : il doit rester au moins un administrateur actif.';
    }

    if ($erreur === '') {
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $succes = 'Utilisateur supprimé.';
        $utilisateur = null;
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Supprimer un utilisateur</title><link rel="stylesheet" href="css/style.css"></head>
<body><main class="container narrow">
<h1>Supprimer un utilisateur</h1><p><a href="utilisateurs.php">Retour à la liste</a></p>
<?php if ($erreur): ?><p class="message error"><?= e($erreur) ?></p><?php endif; ?>
<?php if ($succes): ?><p class="message success"><?= e($succes) ?></p><?php endif; ?>
<?php if ($utilisateur !== null): ?>
<p>Confirmer la suppression de <strong><?= e($utilisateur['username']) ?></strong> ?</p>
<form method="POST"><button class="danger" type="submit">Supprimer définitivement</button></form>
<?php endif; ?>
</main></body></html>
