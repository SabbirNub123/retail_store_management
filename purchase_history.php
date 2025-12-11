<?php
include 'auth_check.php';
include 'db_connect.php';

// Fetch purchase history with product name
$query = "SELECT ph.id, p.name AS product_name, ph.quantity, ph.total_cost, ph.purchase_date 
          FROM purchase_history ph 
          JOIN products p ON ph.product_id = p.id 
          ORDER BY ph.purchase_date DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Purchase History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Retail Store</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="purchase.php">Purchase Product</a>
        <a href="sell.php">Sell Product</a>
        <a href="purchase_history.php" class="active">Purchase History</a>
        <a href="sell_history.php">Sell History</a>
        <a href="report.php">Report</a>
        <a href="logout.php" style="color: #e74c3c;">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-container">
            <h2>Purchase History</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Quantity (kg)</th>
                        <th>Total Cost (tk)</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['product_name'] ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td><?= $row['total_cost'] ?></td>
                        <td><?= date('d-M-Y H:i', strtotime($row['purchase_date'])) ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <p style="text-align:center;">
                <a href="dashboard.php">⬅ Back to Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>