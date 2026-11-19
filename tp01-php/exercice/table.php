<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Multiplication Table</title>
</head>
<body>

    <h1>Multiplication Table</h1>

    <form method="get">

        <label for="nombre">Enter a number:</label>

        <input
            type="number"
            id="nombre"
            name="nombre"
            step="any"
            required
        >

        <button type="submit">Display Table</button>

    </form>

    <?php

    if (isset($_GET['nombre'])) {

        $nombre = $_GET['nombre'];

        if ($nombre !== false) {

            echo "<h2>Multiplication table of ".$_GET['nombre']. "</h2><table border='1' cellpadding='8'><tr><th>Calculation</th><th>Result</th></tr>";
            for ($i = 1; $i <= 10; $i++) {
                $resultat = $nombre * $i;
                echo "<tr><td>". $_GET['nombre']. " x $i</td><td>$resultat</td></tr>";
            }
            echo "</table>";

        } else {

            echo "<p>Please enter a valid number.</p>";

        }
    }

    ?>

</body>
</html>