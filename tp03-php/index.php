<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="index.php">Liste des etudiantq</a>

    <a href="ajouter.php">Ajout d'un etudiant</a>

    <a href="rechercher.php">Recherche d'un etudiant</a>

    <h2>Liste Des Etudiants</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>First Name</th>
        <th>Age</th>
        <th>Formation</th>
        <th>Average</th>
        <th>Result</th>
    </tr>

    <?php 
    
    $etudiants = [

        [
            "id" => 1,
            "nom" => "Ahmed",
            "prenom" => "Khediri",
            "age" => 20,
            "formation" => "Informatique",
            "moyenne" => 14.5
        ],

        [
            "id" => 2,
            "nom" => "Sami",
            "prenom" => "Ben Ali",
            "age" => 22,
            "formation" => "Informatique",
            "moyenne" => 12
        ],

        [
            "id" => 3,
            "nom" => "Nour",
            "prenom" => "Trabelsi",
            "age" => 19,
            "formation" => "Gestion",
            "moyenne" => 16
        ]
    ];
    foreach ($etudiants as $etudiant): ?>

        <tr>

            <td><?= $etudiant['id'] ?></td>

            <td><?= htmlspecialchars($etudiant['nom']) ?></td>

            <td><?= htmlspecialchars($etudiant['prenom']) ?></td>

            <td><?= $etudiant['age'] ?></td>

            <td><?= htmlspecialchars($etudiant['formation']) ?></td>

            <td><?= $etudiant['moyenne'] ?></td>

            <td><?= resultat($etudiant['moyenne']) ?></td>

        </tr>

    <?php endforeach; ?>

</table>
</body>
</html>