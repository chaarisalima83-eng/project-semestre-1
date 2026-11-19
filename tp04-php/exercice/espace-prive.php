<?php 
session_start();
if (isset($_SESSION['nom'])){
    echo "Bienvenue dans votre espace prive.";
}else{
    echo "Accés refusé";
}
?>