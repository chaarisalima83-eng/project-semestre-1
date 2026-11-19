 <?php
setcookie("langue", "fr", time() + 3600);
setcookie("theme","dark", time() + 3600);
setcookie("nom","Ahmed",time() + 3600);
if (isset($_COOKIE['nom']) && isset($_COOKIE['theme']) && isset($_COOKIE['langue'])) {
echo "nom : ". $_COOKIE['nom']."<br>";
echo "theme : ". $_COOKIE['theme']."<br>";
echo "Langue : " . $_COOKIE['langue']."<br>";
} else {
echo "Cookie absent.";
}
?>