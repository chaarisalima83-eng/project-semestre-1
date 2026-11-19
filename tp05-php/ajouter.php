<?php require_once __DIR__ . '/connexion.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <label for="nom">Nom :</label>
        <input id="nom" type="text" name="nom" required><br>
        <label for="prenom">Prénom :</label>
        <input id="prenom" type="text" name="prenom" required><br>
        <label for="age">Âge :</label>
        <input id="age" type="number" name="age" min="16" max="100" required><br>
        <label for="formation">Formation :</label>
        <input id="formation" type="text" name="formation" required><br>
        <label for="moyenne">Moyenne :</label>
        <input id="moyenne" type="number" name="moyenne"
        min="0" max="20" step="0.01" required> <br>
        <button type="submit">Ajouter</button>
    </form>
    <?php
        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $age=$_POST['age'];
        $formation=$_POST['formation'];
        $moyenne=$_POST['moyenne'];
        if ($nom=="" || $prenom=="" || $age=="" || $formation=="" || $moyenne==""){
            die("donnees invalides");
        }else{
            $sql = "INSERT INTO etudiants
            (nom, prenom, age, formation, moyenne)
            VALUES
            (:nom, :prenom, :age, :formation, :moyenne)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'age' => $age,
            'formation' => $formation,
            'moyenne' => $moyenne
            ]);
            if ($stmt<1){
                die("ajout impossible");
            }else{
                echo "etudiant ajoutee avec succes";
            }
        }
    ?>
</body>
</html>