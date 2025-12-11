<?php
include 'auth_check.php';
include 'db_connect.php';

$products = mysqli_query($conn, "SELECT * FROM products WHERE quantity > 0");

if (isset($_POST['sell_product'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $query = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id'");
    $product = mysqli_fetch_assoc($query);

    if ($product['quantity'] >= $quantity) {
        $total_sale = $product['sell_price'] * $quantity;
        $new_quantity = $product['quantity'] - $quantity;
        
        mysqli_query($conn, "UPDATE products SET quantity='$new_quantity' WHERE id='$product_id'");
        mysqli_query($conn, "INSERT INTO sell_history (product_id, quantity, total_sale) 
                             VALUES ('$product_id', '$quantity', '$total_sale')");

        $msg = "Product Sold! Quantity: $quantity kg | Total: $total_sale tk";
    } else {
        $msg = "Not enough stock! Available: {$product['quantity']} kg";
    }
    
    $products = mysqli_query($conn, "SELECT * FROM products WHERE quantity > 0");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sell Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <h2>🛒 Retail Store</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="purchase.php">Purchase Product</a>
        <a href="sell.php" class="active">Sell Product</a>
        <a href="purchase_history.php">Purchase History</a>
        <a href="sell_history.php">Sell History</a>
        <a href="report.php">Report</a>
        <a href="logout.php" style="color: #ff6b6b;">Logout</a>
    </div>

    <div class="main-content">
        <div class="dashboard-container">
            <h2>💵 Sell Product</h2>
            
            <?php if (!empty($msg)) echo "<p class='msg'>$msg</p>"; ?>

            <form method="POST" class="form-box center-form">
                <select name="product_id" required>
                    <option value="">-- Select Product --</option>
                    <?php while($p = mysqli_fetch_assoc($products)) { ?>
                    <option value="<?= $p['id'] ?>">
                        <?= $p['name'] ?> (Stock: <?= $p['quantity'] ?> kg @ <?= $p['sell_price'] ?> tk/kg)
                    </option>
                    <?php } ?>
                </select>
                <input type="number" step="0.01" name="quantity" placeholder="Quantity to Sell (kg)" required>
                <button type="submit" name="sell_product">💰 Sell Now</button>
            </form>

            <p style="text-align:center;">
                <a href="dashboard.php">⬅ Back to Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>