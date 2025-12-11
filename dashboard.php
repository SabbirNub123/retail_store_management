<?php include 'auth_check.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Retail Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>🛒 Retail Store</h2>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="products.php">Manage Products</a>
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
            <h2>Welcome  <?php echo $_SESSION['username']; ?> 👋</h2>
            
            <div style="text-align: center; margin: 50px 0; font-size: 100px; opacity: 0.8;">
                🛒💰📊
            </div>

            <div class="menu">
                <a href="products.php">📦 Manage Products</a>
                <a href="purchase.php">🛍️ Purchase Product</a>
                <a href="sell.php">💵 Sell Product</a>
                <a href="purchase_history.php">📋 Purchase History</a>
                <a href="sell_history.php">📜 Sell History</a>
                <a href="report.php">📊 Profit Report</a>
            </div>
        </div>
    </div>
</body>
</html>