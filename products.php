<?php
include 'auth_check.php';
include 'db_connect.php';

// Add Product
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $buy_price = $_POST['buy_price'];
    $sell_price = $_POST['sell_price'];

    $query = "INSERT INTO products (name, category, quantity, buy_price, sell_price) 
              VALUES ('$name', '$category', '$quantity', '$buy_price', '$sell_price')";
    
    if (mysqli_query($conn, $query)) {
        $msg = "✅ Product Added Successfully!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}

// Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id='$id'");
    $msg = "✅ Product Deleted!";
}

// Fetch Products
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>🛒 Retail Store</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php" class="active">Manage Products</a>
        <a href="purchase.php">Purchase Product</a>
        <a href="sell.php">Sell Product</a>
        <a href="purchase_history.php">Purchase History</a>
        <a href="sell_history.php">Sell History</a>
        <a href="report.php">Report</a>
        <a href="logout.php" style="color: #ff6b6b;">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-container">
            <h2>📦 Manage Products</h2>
            
            <?php if (!empty($msg)) echo "<p class='msg'>$msg</p>"; ?>

            <!-- Add Product Form -->
            <form method="POST" class="form-box">
                <input type="text" name="name" placeholder="Product Name" required>
                <input type="text" name="category" placeholder="Category" required>
                <input type="number" step="0.01" name="quantity" placeholder="Quantity (kg)" required>
                <input type="number" step="0.01" name="buy_price" placeholder="Buy Price (tk)" required>
                <input type="number" step="0.01" name="sell_price" placeholder="Sell Price (tk)" required>
                <button type="submit" name="add_product">➕ Add Product</button>
            </form>

            <!-- Products Table -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Quantity (kg)</th>
                        <th>Buy Price (tk)</th>
                        <th>Sell Price (tk)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($products) > 0) {
                        while($row = mysqli_fetch_assoc($products)) { 
                    ?>
                        <tr>
                            <td data-label="ID"><?= $row['id'] ?></td>
                            <td data-label="Name"><?= $row['name'] ?></td>
                            <td data-label="Category"><?= $row['category'] ?></td>
                            <td data-label="Quantity"><?= $row['quantity'] ?></td>
                            <td data-label="Buy Price"><?= $row['buy_price'] ?></td>
                            <td data-label="Sell Price"><?= $row['sell_price'] ?></td>
                            <td data-label="Action">
                                <a href="products.php?delete=<?= $row['id'] ?>" class="delete" 
                                   onclick="return confirm('Delete this product?')">🗑️ Delete</a>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center; padding:30px; color:#999;'>No products yet. Add your first product above! 📦</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <p style="text-align:center;">
                <a href="dashboard.php">⬅ Back to Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>