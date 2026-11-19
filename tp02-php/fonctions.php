<?php
        $etudiants = [
        [
        "nom" => "Khediri",
        "prenom" => "Ahmed",
        "age" => 20,
        "moyenne" => 14.5
        ],
        [
        "nom" => "Ali",
        "prenom" => "Sami",
        "age" => 21,
        "moyenne" => 11.5
        ],
        [
        "nom" => "Ben Salah",
        "prenom" => "Nour",
        "age" => 19,
        "moyenne" => 16
        ],
    [
        "nom" => "Trabelsi",
        "prenom" => "Amine",
        "age" => 22,
        "formation" => "Informatique",
        "moyenne" => 8.5
    ],
    [
        "nom" => "Mansouri",
        "prenom" => "Sara",
        "age" => 20,
        "formation" => "Informatique",
        "moyenne" => 12.5
    ],
    [
        "nom" => "Bouzid",
        "prenom" => "Yassine",
        "age" => 21,
        "formation" => "Informatique",
        "moyenne" => 9
    ]
        ];
        function afficherBonjour()
        {
        echo "<br> Bonjour !";
        }
        afficherBonjour();
        function afficherBonjour2($nom)
        {
        echo "<br> Bonjour <br>" . $nom;
        }
        afficherBonjour2("Ahmed");
        echo "<br>";
        function additionner($a, $b)
        {
        return $a + $b;
        }
        $resultat = additionner(10, 20);
        echo $resultat;
        echo "<br>";
        function calculerMoyenne($note1, $note2, $note3)
        {
        return ($note1 + $note2 + $note3) / 3;
        }
        echo calculerMoyenne(12, 15, 18);
        echo "<br>";
        function determinerResultat($moyenne)
        {
        if ($moyenne >= 10) {
        return "Admis";
        }
        return "Ajourné";
        }
        function appreciation($moyenne)
        {
        if ($moyenne < 10) {
        return "Insuffisant";
        } elseif ($moyenne < 12) {
        return "Passable";
        } elseif ($moyenne < 14) {
        return "Assez bien";
        } elseif ($moyenne < 16) {
        return "Bien";
        }

        return "Très bien";
        }
        function afficherEtudiant($etudiant)
        {
        echo "<p>Nom : {$etudiant['nom']}</p>";
        echo "<p>Prénom : {$etudiant['prenom']}</p>";
        echo "<p>Âge : {$etudiant['age']}</p>";
        echo "<p>Moyenne : {$etudiant['moyenne']}</p>";
        echo "<p>Résultat : " .
        determinerResultat($etudiant['moyenne']) . "</p>";
        echo "<p>Appréciation : " .
        appreciation($etudiant['moyenne']) . "</p>";
        }
        foreach ($etudiants as $etudiant) {
            afficherEtudiant($etudiant);
        }
        function calculerMoyenneClasse($etudiants)
        {
        $somme = 0;

        foreach ($etudiants as $etudiant) {
        $somme += $etudiant["moyenne"];
        }
        return $somme / count($etudiants);
        }
        echo "Moyenne de la classe : ".calculerMoyenneClasse($etudiants);
        function rechercherEtudiant($etudiants, $nom)
        {
        foreach ($etudiants as $etudiant) {
        if ($etudiant["nom"] === $nom) {
        return $etudiant;
        }
        }
        return null;
        }
        $etudiant = rechercherEtudiant($etudiants, "Khediri");
        if ($etudiant !== null) {
        afficherEtudiant($etudiant);
        } else {
        echo "Étudiant introuvable.";
        }
        function obtenirAdmis($etudiants)
        {
        $admis = [];

        foreach ($etudiants as $etudiant) {
        if ($etudiant["moyenne"] >= 10) {
        $admis[] = $etudiant;
        }
        }
        return $admis;
        }
        $listeAdmis = obtenirAdmis($etudiants);

        echo "<h2>Étudiants admis</h2>";

        foreach ($listeAdmis as $etudiant) {
            echo "<p>". $etudiant["prenom"] . " ". $etudiant["nom"]
                . " ". $etudiant["moyenne"]. "</p>";
        }
        function filtrerParMoyenne($etudiants, $moyenneMinimale)
        {
        $resultat = [];

        foreach ($etudiants as $etudiant) {
        if ($etudiant["moyenne"] >= $moyenneMinimale) {
        $resultat[] = $etudiant;
        }
        }
        return $resultat;
        }
        $etudiantsBienClasses =filtrerParMoyenne($etudiants, 14);
        echo "<h2>Étudiants admis mention bien</h2>";
        foreach ($etudiantsBienClasses as $etudiant) {
        echo "<p>"
            . $etudiant["prenom"] . " "
            . $etudiant["nom"]
            . " - "
            . $etudiant["moyenne"]
            . "</p>";
         }
    function  trouverMeilleurEtudiant($etudiants){
        $meilleur = $etudiants[0];

        foreach ($etudiants as $etudiant) {
            if ($etudiant["moyenne"] > $meilleur["moyenne"]) {
                $meilleur = $etudiant;
            }
        }

        return $meilleur;
        }
?>