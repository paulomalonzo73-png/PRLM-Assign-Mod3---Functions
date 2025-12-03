<?php
require "header.php";
require "candy_data.php";

// functions
function get_reorder_message(int $stock): string {
    return ($stock < 10) ? "Yes" : "No";
}

function get_total_value(float $price, int $quantity): float {
    return $price * $quantity;
}

function get_tax_due(float $price, int $quantity, int $rate = 0): float {
    return $price * $quantity * ($rate / 100);
}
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

<h2>Stock Control</h2>

<table>
    <tr>
        <th>Product</th>
        <th>Stock</th>
        <th>Re-Order</th>
        <th>Total Value (₱)</th>
        <th>Tax Due (₱)</th>
    </tr>

    <?php foreach ($hahahardcandy as $product_name => $data): ?>
        <?php
        $price = $data["price"];
        $stock = $data["stock"];
        ?>
        <tr>
            <td><?php echo $product_name; ?></td>
            <td><?php echo $stock; ?></td>
            <td><?php echo get_reorder_message($stock); ?></td>
            <td><?php echo "₱" . number_format(get_total_value($price, $stock), 2); ?></td>
            <td><?php echo "₱" . number_format(get_tax_due($price, $stock, $taxRate), 2); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'footer.php'; ?>
