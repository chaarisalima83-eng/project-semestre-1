<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Profil étudiant</h1>
    <?php 
    $prenom="Ali";
    $nom="Ahmed";
    $age=20;
    $formation="Informatique";
    $annee=2;
    $fullname=$nom." ".$prenom;
    $moyenne=14.5;
    echo "<p>Nom complet: $fullname</p>";
    echo "<p>Age: $age ans</p>";
    echo "<p>Formation: $formation</p>";
    echo "<p>Annee: $annee eme annee</p>";
    echo "<p>Moyenne: $moyenne</p>";
    echo "<p>Resultat: ";
    if($moyenne<10){
        echo "Anne non validee </p>";
    }else{
        echo "Anne validee </p>";
    }
    ?>
</body>
</html>