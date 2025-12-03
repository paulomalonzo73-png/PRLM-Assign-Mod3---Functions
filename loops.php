<?php
require "header.php";
require "candy_data.php";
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
    <h2>Loops</h2>

    <h3>5. For Loop (Stock Batches)</h3>

        <?php for ($i = 1; $i <= 5; $i++): ?>
            <li>Stock batch #<?= $i ?> ready!</li>
        <?php endfor; ?>

    <h3>6. While Loop (Countdown)</h3>
    <?php
    $count = 3;
    while ($count > 0) {
        echo "<p>Sale starts in: $count</p>";
        $count--;
    }
    ?>

    <h3>7. Do...While Loop</h3>
    <?php
    $tries = 1;
    do {
        echo "<p>Generating promo code attempt #$tries...</p>";
        $tries++;
    } while ($tries <= 3);
    ?>
</div>

<?php include "footer.php"; ?>
