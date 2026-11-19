<?php $notes = [12, 15, 9, 14, 16];

function calculerSomme($notes)
{
    return array_sum($notes);
}


function calculerMoyenne($notes)
{
    if (count($notes) === 0) {
        return 0;
    }

    return calculerSomme($notes) / count($notes);
}


function trouverMaximum($notes)
{
    if (count($notes) === 0) {
        return null;
    }

    return max($notes);
}


function trouverMinimum($notes)
{
    if (count($notes) === 0) {
        return null;
    }

    return min($notes);
}


function compterNotesAdmissibles($notes)
{
    $nombre = 0;

    foreach ($notes as $note) {
        if ($note >= 10) {
            $nombre++;
        }
    }

    return $nombre;
}


echo "<h1>Gestion des notes</h1>";

echo "<p>Notes : ";
foreach($notes as $note){
    echo $note." / ";
}

echo "</p>";

echo "<p>Somme : " . calculerSomme($notes) . "</p>";

echo "<p>Moyenne : "
    . number_format(calculerMoyenne($notes), 2)
    . "</p>";

echo "<p>Note maximale : " . trouverMaximum($notes) . "</p>";

echo "<p>Note minimale : " . trouverMinimum($notes) . "</p>";

echo "<p>Nombre de notes supérieures ou égales à 10 : "
    . compterNotesAdmissibles($notes)
    . "</p>";

?>
        