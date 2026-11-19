<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <form action="" method="get">
        <table>
            <tr><td><label for="nom">Nom</label></td><td>: <input type="text" name="nom" id="nom" require></td></tr>
            <tr><td><label for="prenom">Prenom</label></td><td>: <input type="text" name="prenom" id="prenom" require></td></tr>
            <tr><td><label for="age">Age</label></td><td>: <input type="number" name="age" id="age" min=18 require></td></tr>
            <tr><td><label for="formation">Formation</label></td><td>: <input type="text" name="formation" id="formation" require></td></tr>
            <tr><td><label for="moyenne">Moyenne</label></td><td>: <input type="number" id="moy" name="moy" min="0" max="20" step="0.01" require></td></tr>
            <tr><td></td><td><button type="submit">Envoyer</button></td></tr>
        </table>
    </form>
    <?php 
    if (isset($_GET['nom'],$_GET['prenom'],$_GET['age'],$_GET['formation'],$_GET['moy'])){
        $nom=$_GET['nom'];
        $prenom=$_GET['prenom'];
        $age=$_GET['age'];
        $formation=$_GET['formation'];
        $moy=$_GET['moy'];
    }
    if ($moy<10){
        $resultat="Annee non validee";
    }else{
        $resultat="Annee validee";
    }
    echo "<hr> <h2> FICHE ETUDIANT </h2> <p> Nom: $nom </p> <p>Prenom: $prenom</p> <p>Age: $age</p> <p>Formation: $formation</p> <p>Moyenne: $moy</p> <p>Resultat: $resultat</p> <hr>";
    ?>
</body>
</html>