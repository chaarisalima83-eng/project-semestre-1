<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) exit('Identifiant invalide.');

$stmt = $pdo->prepare("SELECT id, nom, prenom, email FROM etudiants WHERE id = :id");
$stmt->execute(['id' => $id]);
$etudiant = $stmt->fetch();
if (!$etudiant) exit('Étudiant introuvable.');

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nom === '' || $prenom === '') $erreurs[] = 'Le nom et le prénom sont obligatoires.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "L'adresse email est invalide.";

    if (!$erreurs) {
        $stmt = $pdo->prepare("UPDATE etudiants SET nom = :nom, prenom = :prenom, email = :email WHERE id = :id");
        $stmt->execute(['nom' => $nom, 'prenom' => $prenom, 'email' => $email, 'id' => $id]);
        header('Location: etudiants.php');
        exit;
    }
    $etudiant = ['id' => $id, 'nom' => $nom, 'prenom' => $prenom, 'email' => $email];
}
?>
<!DOCTYPE html>
<html lang="fr"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Modifier un étudiant</title><link rel="stylesheet" href="css/style.css"></head>
<body><main class="container narrow">
<h1>Modifier un étudiant</h1>
<?php foreach ($erreurs as $erreur): ?><p class="message error"><?= e($erreur) ?></p><?php endforeach; ?>
<form method="POST">
<label for="nom">Nom</label><input id="nom" name="nom" value="<?= e($etudiant['nom']) ?>" required>
<label for="prenom">Prénom</label><input id="prenom" name="prenom" value="<?= e($etudiant['prenom']) ?>" required>
<label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($etudiant['email']) ?>">
<button type="submit">Enregistrer les modifications</button>
</form>
<p><a href="etudiants.php">Retour à la liste</a></p>
</main></body></html>
