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
    $nouvelEtat = filter_var($_POST['actif'] ?? null, FILTER_VALIDATE_INT);
    if (!in_array($nouvelEtat, [0, 1], true)) {
        $erreur = 'Valeur invalide.';
    } elseif ((int)$utilisateur['id'] === (int)$_SESSION['user_id'] && $nouvelEtat === 0) {
        $erreur = 'Vous ne pouvez pas désactiver votre propre compte.';
    } else {
        if ($utilisateur['role'] === 'admin' && (int)$utilisateur['actif'] === 1 && $nouvelEtat === 0) {
            $nb = (int)$pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'admin' AND actif = 1")->fetchColumn();
            if ($nb <= 1) $erreur = 'Impossible : il doit rester au moins un administrateur actif.';
        }
        if ($erreur === '') {
            $stmt = $pdo->prepare("UPDATE utilisateurs SET actif = :actif WHERE id = :id");
            $stmt->execute(['actif' => $nouvelEtat, 'id' => $id]);
            $utilisateur['actif'] = $nouvelEtat;
            $succes = 'Statut mis à jour.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Activer / Désactiver</title><link rel="stylesheet" href="css/style.css"></head>
<body><main class="container narrow">
<h1>Statut de <?= e($utilisateur['username']) ?></h1><p><a href="utilisateurs.php">Retour à la liste</a></p>
<?php if ($erreur): ?><p class="message error"><?= e($erreur) ?></p><?php endif; ?>
<?php if ($succes): ?><p class="message success"><?= e($succes) ?></p><?php endif; ?>
<p>Statut actuel : <strong><?= (int)$utilisateur['actif'] === 1 ? 'Actif' : 'Inactif' ?></strong></p>
<form method="POST">
<?php if ((int)$utilisateur['actif'] === 1): ?>
<input type="hidden" name="actif" value="0"><button class="danger" type="submit">Désactiver</button>
<?php else: ?>
<input type="hidden" name="actif" value="1"><button type="submit">Activer</button>
<?php endif; ?>
</form></main></body></html>
