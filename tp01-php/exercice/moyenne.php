<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Average Calculator</title>
</head>
<body>

    <h1>Calculate Your Average</h1>

    <form method="get">

        <p>
            <label for="note1">First grade:</label>
            <input
                type="number"
                id="note1"
                name="note1"
                min="0"
                max="20"
                step="any"
                required
            >
        </p>

        <p>
            <label for="note2">Second grade:</label>
            <input
                type="number"
                id="note2"
                name="note2"
                min="0"
                max="20"
                step="any"
                required
            >
        </p>

        <p>
            <label for="note3">Third grade:</label>
            <input
                type="number"
                id="note3"
                name="note3"
                min="0"
                max="20"
                step="any"
                required
            >
        </p>

        <button type="submit">Calculate Average</button>

    </form>

    <?php

    if (isset($_GET['note1'], $_GET['note2'], $_GET['note3'])) {

        $note1 =$_GET['note1'];
        $note2 = $_GET['note2'];
        $note3 =$_GET['note3'];
        $moyenne = ($note1 + $note2 + $note3) / 3;

            if ($moyenne < 10) {
                $appreciation = "Insuffisant";
            } elseif ($moyenne < 12) {
                $appreciation = "Passable";
            } elseif ($moyenne < 14) {
                $appreciation = "Assez bien";
            } elseif ($moyenne < 16) {
                $appreciation = "Bien";
            } else {
                $appreciation = "Très bien";
            }

            echo "<h2>Results</h2><p>Grade 1: $note1</p><p>Grade 2: $note2</p><p>Grade 3: $note3</p><p>Average: " . round($moyenne, 2) . "</p><p>Appreciation: $appreciation</p>";

        } else {

            echo "<p>Enter three valid grades between 0 and 20.</p>";

        }

    ?>

</body>
</html>