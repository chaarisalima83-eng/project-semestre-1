<?php

$etudiants = [

    [
        "nom" => "Ahmed",
        "prenom" => "Khediri",
        "age" => 20,
        "formation" => "Informatique",
        "moyenne" => 14.5
    ],

    [
        "nom" => "Sami",
        "prenom" => "Ben Ali",
        "age" => 22,
        "formation" => "Informatique",
        "moyenne" => 12
    ],

    [
        "nom" => "Nour",
        "prenom" => "Trabelsi",
        "age" => 19,
        "formation" => "Gestion",
        "moyenne" => 16
    ],

    [
        "nom" => "Amine",
        "prenom" => "Mansouri",
        "age" => 21,
        "formation" => "Informatique",
        "moyenne" => 9
    ]

];

if (isset($_GET['nom'])) {

    $recherche = trim($_GET['nom']);

    $trouve = false;

    foreach ($etudiants as $etudiant) {

        if ($etudiant['nom'] == $recherche) {
            echo "Name: " . htmlspecialchars($etudiant['nom']) . "<br>";
            echo "First Name: " . htmlspecialchars($etudiant['prenom']) . "<br>";
            echo "Age: " . $etudiant['age'] . "<br>";
            echo "Formation: " . htmlspecialchars($etudiant['formation']) . "<br>";
            echo "Average: " . $etudiant['moyenne'] . "<br>";

            $trouve = true;

        }

    }

    if (!$trouve) {
        echo "<p>Student not found.</p>";
    }

}

?>

</body>
</html>
<form method="GET">
<input type="text" name="nom">
<button type="submit">Rechercher</button>
</form>