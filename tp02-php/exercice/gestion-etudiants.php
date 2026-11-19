<?php
require_once "fonctions.php";


$nombreEtudiants = count($etudiants);
$moyenneClasse = calculerMoyenneClasse($etudiants);
$nombreAdmis = count(obtenirAdmis($etudiants));
$meilleuretud= trouverMeilleurEtudiant($etudiants) ;

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
</head>
<body>

<h1>Gestion des étudiants</h1>

<h2>Statistiques</h2>

<p>Nombre d'étudiants : <?= $nombreEtudiants ?></p>

<p>
    Moyenne de la classe :
    <?= $moyenneClasse ?>
</p>

<p>Nombre d'admis : <?= $nombreAdmis ?></p>

<h2>Recherche par nom</h2>

<form method="get" action="gestion-etudiants.php">
    <label for="nom">Nom de l'étudiant :</label>
    <input
        type="text"
        id="nom"
        name="nom"
    >
    <button type="submit">Rechercher</button>
</form>
<?php
    $etudiant = rechercherEtudiant($etudiants, $_GET['nom']);
            if ($etudiant !== null) {
            afficherEtudiant($etudiant);
            } else {
            echo "Étudiant introuvable.";
            }

?>
<h2>Filtrer par moyenne</h2>
<form method="get" action="gestion-etudiants.php">
    <label for="moyennechoisi">Choisir une moyenne :</label>
    <input
        type="number"
        id="moyennec"
        name="moyennec"
        min="0"
        max="20"
    >
    <button type="submit">Filtrer</button>
</form>

<table border="1">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Moyenne</th>
    </tr>

    <?php 
    $etudiantsBienClasses =filtrerParMoyenne($etudiants, $_GET['moyennec']);
    afficherEtudiant($etudiantsBienClasses) ?>
</table>
<h2>Meilleur étudiant</h2>

<?php if ($meilleuretud !== null): ?>
    <p>Nom : <?= $meilleuretud["nom"] ?></p>
    <p>Prénom : <?= $meilleuretud["prenom"] ?></p>
    <p>Moyenne : <?= $meilleuretud["moyenne"] ?></p>
<?php else: ?>
    <p>Aucun étudiant dans la liste.</p>
<?php endif; ?>
</body>
</html>