
<!doctype html>
    <html lang="fr">
    <meta charset="utf-8">

    <body>
        <?php 
        $etudiants = ["Ahmed", "Sami", "Nour", "Amine"];
        $nomrecherche= "Nour";
        if (in_array($nomrecherche, $etudiants)) {
            echo "etudiant trouve.";
        }else{
            echo "etudiant non trouve";
        }
            $etudiants = [
        "nom" => "Khediri",
        "prenom" => "Ahmed",
        "age" => 20,
        "formation" => "Informatique",
        "moyenne" => 14.5,
        "tel" => 12345678,
        "ville" => "sousse",
        "niveau" => 2
        ];
        echo "<p>Nom : {$etudiants['nom']}</p>";
        echo "<p>Prénom : {$etudiants['prenom']}</p>";
        echo "<p>Âge : {$etudiants['age']}</p>";
        echo "<p>Formation : {$etudiants['formation']}</p>";
        echo "<p>Moyenne : {$etudiants['moyenne']}</p>";
        echo "<p>Telephone : {$etudiants['tel']}</p>";
        echo "<p>Ville : {$etudiants['ville']}</p>";
        echo "<p>Niveau : {$etudiants['niveau']}</p>";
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
        ]
        ];
        foreach($etudiants as $etudiant){
            echo "<p>Nom : {$etudiant['nom']}</p>";
            echo "<p>Prénom : {$etudiant['prenom']}</p>";
            echo "<p>Âge : {$etudiant['age']}</p>";
            echo "<p>Formation : {$etudiant['formation']}</p>";
            echo "<p>Moyenne : {$etudiant['moyenne']}</p>";
        }

        ?>
       <h2>Liste des étudiants</h2>

        <table border="1">
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Âge</th>
                <th>Moyenne</th>
            </tr>

            <?php
            foreach ($etudiants as $etudiant) {
                echo "<tr>
                        <td>" . $etudiant["nom"] . "</td>
                        <td>" . $etudiant["prenom"] . "</td>
                        <td>" . $etudiant["age"] . "</td>
                        <td>" . $etudiant["moyenne"] . "</td>
                    </tr>";
            }
            ?>
        </table>
        </body>
        </html>