<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) exit('Identifiant invalide.');

$stmt = $pdo->prepare("SELECT id, nom, prenom FROM etudiants WHERE id = :id");
$stmt->execute(['id' => $id]);
$etudiant = $stmt->fetch();
if (!$etudiant) exit('Étudiant introuvable.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = :id");
    $stmt->execute(['id' => $id]);
    header('Location: etudiants.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Supprimer un étudiant</title><link rel="stylesheet" href="css/style.css"></head>
<body><main class="container narrow">
<h1>Supprimer un étudiant</h1>
<p>Voulez-vous vraiment supprimer <strong><?= e($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></strong> ?</p>
<form method="POST"><button class="danger" type="submit">Confirmer la suppression</button></form>
<p><a href="etudiants.php">Annuler</a></p>
</main></body></html>
