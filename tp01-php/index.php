<?php
$nom = "Ahmed";
$prenom = "Ali";
$formation = "Informatique";
$annee = 2;
$a = 15; $b = 4;
$note = 14.5;
if ($note < 10) $appreciation = "Ajourné";
elseif ($note < 12) $appreciation = "Passable";
elseif ($note < 14) $appreciation = "Assez bien";
elseif ($note < 16) $appreciation = "Bien";
else $appreciation = "Très bien";
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><title>Premier programme PHP</title></head><body>
<h1>Bienvenue dans mon application PHP</h1>
<p>Nom : <?php echo $nom ?></p>
<p>Prénom : <?php echo $prenom ?></p>
<p>Formation : <?php echo $formation ?></p>
<p>Niveau : <?php echo $annee ?>e année</p>
Somme : <?php echo $a+$b ?><br>
Différence : <?php echo $a-$b ?><br>
Produit : <?php echo $a*$b ?><br>
Quotient : <?php echo $a/$b ?><br>
Reste : <?php echo $a%$b ?><br>
Carré de a : <?php echo $a**2 ?><br>
Moyenne : <?php echo ($a+$b)/2 ?>
<h3>Appréciation</h3><p><?php echo $note ?>/20 : <?php echo $appreciation ?></p>
<h3>Nombres pairs de 1 à 20</h3>
<?php for($i=1;$i<=20;$i++){if($i%2===0) echo $i ;} ?>
</body></html>