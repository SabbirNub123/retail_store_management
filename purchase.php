<?php
include 'auth_check.php';
include 'db_connect.php';

// Fetch products
$products = mysqli_query($conn, "SELECT * FROM products");

// Handle Purchase
if (isset($_POST['purchase_product'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $query = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id'");
    $product = mysqli_fetch_assoc($query);

    $total_cost = $product['buy_price'] * $quantity;
    $new_quantity = $product['quantity'] + $quantity;
    
    mysqli_query($conn, "UPDATE products SET quantity='$new_quantity' WHERE id='$product_id'");
    mysqli_query($conn, "INSERT INTO purchase_history (product_id, quantity, total_cost) 
                         VALUES ('$product_id', '$quantity', '$total_cost')");

    $msg = "✅ Stock Updated! Added $quantity kg. Total Cost: $total_cost tk";
    $products = mysqli_query($conn, "SELECT * FROM products");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Purchase Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <h2>🛒 Retail Store</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="purchase.php" class="active">Purchase Product</a>
        <a href="sell.php">Sell Product</a>
        <a href="purchase_history.php">Purchase History</a>
        <a href="sell_history.php">Sell History</a>
        <a href="report.php">Report</a>
        <a href="logout.php" style="color: #ff6b6b;">Logout</a>
    </div>

    <div class="main-content">
        <div class="dashboard-container">
            <h2>🛍️ Purchase Product (Stock In)</h2>
            
            <?php if (!empty($msg)) echo "<p class='msg success'>$msg</p>"; ?>

            <form method="POST" class="form-box center-form">
                <select name="product_id" required>
                    <option value="">-- Select Product --</option>
                    <?php while($p = mysqli_fetch_assoc($products)) { ?>
                    <option value="<?= $p['id'] ?>">
                        <?= $p['name'] ?> (Current: <?= $p['quantity'] ?> kg @ <?= $p['buy_price'] ?> tk/kg)
                    </option>
                    <?php } ?>
                </select>
                <input type="number" step="0.01" name="quantity" placeholder="Quantity to Purchase (kg)" required>
                <button type="submit" name="purchase_product">🛒 Purchase Now</button>
            </form>

            <p style="text-align:center;">
                <a href="dashboard.php">⬅ Back to Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>