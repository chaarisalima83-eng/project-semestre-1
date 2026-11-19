<?php 
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $age=$_POST['age'];
    $formation=$_POST['formation'];
    $moyenne=$_POST['moyenne'];
    $etudiant = [
        "nom" => $nom,
        "prenom" => $prenom,
        "age" => $age,
        "formation" => $formation,
        "moyenne" => $moyenne
    ];
        $erreurs = [];
    if (empty($_POST['nom'])) {
        $erreurs[] = "Le nom est obligatoire.";
    }
    if (empty($_POST['prenom'])){
        $erreurs[] = "Le prenom est obligatoire.";
    }
    if (empty($_POST['age'])){
        $erreurs[] = "L'age' est obligatoire.";
    }elseif($_POST['age'] < 16 || $_POST['age'] > 40) {
        $erreurs[] = "L'âge doit être compris entre 16 et 40 ans.";
    }
    if (empty($_POST['formation'])){
        $erreurs[] = "La formation est obligatoire.";
    }   
    if (empty($_POST['moyenne'])){
        $erreurs[] = "La moyenne est obligatoire.";
    }elseif($_POST['moyenne'] < 0 || $_POST['moyenne'] > 20) {
        $erreurs[] = "La moyenne doit être compris entre 0 et 20 ans.";
    }
    if (count($erreurs) > 0) {
        foreach ($erreurs as $erreur) {
            echo "<p>$erreur</p>";
        }
    }else{
        $etudiant = [
            "nom" => $nom,
            "prenom" => $prenom,
            "age" => (int)$age,
            "formation" => $formation,
            "moyenne" => (float)$moyenne
        ];

    }
    if ($etudiant !== null) {
        echo "Name: " . htmlspecialchars($etudiant['nom']) . "<br>";
        echo "First Name: " . htmlspecialchars($etudiant['prenom']) . "<br>";
        echo "Age: " . $etudiant['age'] . "<br>";
        echo "Formation: " . htmlspecialchars($etudiant['formation']) . "<br>";
        echo "Average: " . $etudiant['moyenne'] . "<br>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
<label>Nom :</label>
<input type="text" name="nom" value="<?= htmlspecialchars($nom ?? '') ?>"
><br>
<label>Prénom :</label>
<input type="text" name="prenom" value="<?= htmlspecialchars($prenom ?? '') ?>"><br>
<label>Âge :</label>
<input type="number" name="age" value="<?= htmlspecialchars($age ?? '') ?>"><br>
<label>Formation :</label>
<input type="text" name="formation" value="<?= htmlspecialchars($formation ?? '') ?>"><br>
<label>Moyenne :</label>
<input type="number" name="moyenne" min="0" max="20" value="<?= htmlspecialchars($moyenne ?? '') ?>"><br>
<button type="submit">Envoyer</button>
</form>
</body>
</html>
