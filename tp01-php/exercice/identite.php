<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Digital Identity Card</title>
</head>

<body>

    <h1>Digital Identity Card</h1>

    <form method="get">

        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" required>

        <label for="date_naissance">Date de naissance :</label>
        <input
            type="date"
            id="date_naissance"
            name="date_naissance"
            required
        >

        <label for="ville">Ville :</label>
        <input type="text" id="ville" name="ville" required>

        <label for="profession">Profession :</label>
        <input type="text" id="profession" name="profession" required>

        <button type="submit">Créer la carte</button>

    </form>

    <?php

    if (
        isset(
            $_GET['nom'],
            $_GET['prenom'],
            $_GET['date_naissance'],
            $_GET['ville'],
            $_GET['profession']
        )
    ) {

        $nom = trim($_GET['nom']);
        $prenom = trim($_GET['prenom']);
        $dateNaissance = $_GET['date_naissance'];
        $ville = trim($_GET['ville']);
        $profession = trim($_GET['profession']);

        $dateValide = DateTime::createFromFormat(
            '!Y-m-d',
            $dateNaissance
        );

        if (
            $nom !== '' &&
            $prenom !== '' &&
            $ville !== '' &&
            $profession !== '' &&
            $dateValide !== false &&
            $dateValide->format('Y-m-d') === $dateNaissance &&
            $dateNaissance <= date('Y-m-d')
        ) {

            echo "<div class='carte'>";

            echo "<h2>CARTE D'IDENTITÉ</h2>";

            echo "<p><strong>Nom :</strong> "
                . htmlspecialchars($nom) . "</p>";

            echo "<p><strong>Prénom :</strong> "
                . htmlspecialchars($prenom) . "</p>";

            echo "<p><strong>Date de naissance :</strong> "
                . htmlspecialchars($dateNaissance) . "</p>";

            echo "<p><strong>Ville :</strong> "
                . htmlspecialchars($ville) . "</p>";

            echo "<p><strong>Profession :</strong> "
                . htmlspecialchars($profession) . "</p>";

            echo "</div>";

        } else {

            echo "<p>Please enter valid information.</p>";

        }
    }

    ?>

</body>
</html>