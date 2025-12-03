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
    <h2> Welcome to Ha-Ha Hard Candy! </h2>
    <p>Your fun-filled candy shop where every sweet comes with a smile.  
    Explore PHP concepts through candy pricing, stocks, loops, and functions!</p>

    <!-- BEST SELLERS -->
    <h3> Best Sellers </h3>
    <ul style="list-style: none; padding-left: 0;">
        <?php foreach ($best_sellers as $candy => $sold): ?>
            <li><strong><?= $candy ?></strong> – <?= $sold ?> sold</li>
        <?php endforeach; ?>
    </ul>

    <hr>


</div>

<?php include "footer.php"; ?>
