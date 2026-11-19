<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Calculator</title>
</head>
<body>

    <h1>Simple Calculator</h1>

    <form method="get">

        <p>
            <label for="a">First number:</label>
            <input type="number" step="any" id="a" name="a" required>
        </p>

        <p>
            <label for="b">Second number:</label>
            <input type="number" step="any" id="b" name="b" required>
        </p>

        <button type="submit">Calculate</button>

    </form>

    <?php

    if (isset($_GET['a'], $_GET['b'])) {

        $a = $_GET['a'];
        $b = $_GET['b'];

        if ($a !== false && $b !== false) {

            echo "<h2>Results</h2><p>Sum:".($a + $b)."</p><p>Difference:".($a - $b)."</p><p>Product:".($a * $b)."</p>";

            if ($b != 0) {

                echo "<p>Quotient: " . ($a / $b) . "</p>";

                if (floor($a) == $a && floor($b) == $b) {
                    echo "<p>Remainder: " . ($a % $b) . "</p>";
                } else {
                    echo "<p>Remainder: requires integer operands.</p>";
                }

            } else {

                echo "<p>Quotient: Division by zero is impossible.</p>";
                echo "<p>Remainder: Division by zero is impossible.</p>";

            }

        } else {

            echo "<p>Please enter valid numbers.</p>";

        }
    }

    ?>

</body>
</html>