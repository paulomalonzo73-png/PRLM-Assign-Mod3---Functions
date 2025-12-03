<?php
require "header.php";
require "candy_data.php";

// example values to demonstrate control statements
$items = 3;
$cost = 5;
$subtotal = $cost * $items;
$tax = $subtotal * 0.12;
$total = $subtotal + $tax;
?>

<link rel="stylesheet" href="styles.css">

<!-- navigation -->
<nav>
    <a href="index.php">Home</a> |
    <a href="functions.php">Functions</a> |
    <a href="control_statements.php">Control Statements</a> |
    <a href="loops.php">Loops</a>
</nav>
<hr>

<div class="section-box">
    <h2>Control Statements</h2>

    <!-- IF / ELSE -->
    <h3>1. If / Else</h3>
    <?php
        echo ($total > 50)
            ? "<p>Your order qualifies for <strong>FREE small candy!</strong></p>"
            : "<p>Add more items to get a freebie.</p>";
    ?>

    <!-- IF - ELSEIF - ELSE -->
    <h3>2. If – Elseif – Else</h3>
    <?php
        if ($total > 150) {
            echo "<p>You get a <strong>20% discount</strong>.</p>";
        } elseif ($total > 80) {
            echo "<p>You get a <strong>10% discount</strong>.</p>";
        } else {
            echo "<p>No discount for now.</p>";
        }
    ?>

    <!-- SWITCH -->
    <h3>3. Switch (Candy Category)</h3>
    <?php
        $selected = "Giggle Rocks";

        switch ($selected) {
            case "Giggle Rocks":
                echo "<p>Category: <strong>Sour Candy</strong></p>";
                break;
            case "Crack-Up Crystals":
                echo "<p>Category: <strong>Premium Candy</strong></p>";
                break;
            case "Ha-Ha Hard Candy":
                echo "<p>Category: <strong>Classic Hard Candy</strong></p>";
                break;
            default:
                echo "<p>Unknown candy type</p>";
        }
    ?>

    <!-- MATCH -->
    <h3>4. Match (Sweetness Level)</h3>
    <?php
        $sweetness = 3;

        $result = match($sweetness) {
            1 => "Mild Sweet",
            2 => "Normal Sweetness",
            3 => "Super Sweet!",
            default => "Unknown Sweetness Level"
        };

        echo "<p>Sweetness Level: <strong>$result</strong></p>";
    ?>
</div>

<?php include "footer.php"; ?>
