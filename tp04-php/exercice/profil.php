<?php 
session_start();
echo "<table><tr><td> Nom</td><td>: ". $_SESSION['nom'] ."</td></tr><tr><td>Prénom</td><td>: ". $_SESSION['prenom']."</td></tr><tr><td>Formation</td><td> : ".$_SESSION['formation']."</td></tr><tr><td>Age</td><td>: ". $_SESSION['age']."</td></tr><tr><td>Email</td><td>: ". $_SESSION['email']."</td></tr></table>";
?>
