<?php
include 'auth_check.php';
include 'db_connect.php';

$purchase_query = mysqli_query($conn, "SELECT SUM(total_cost) AS total_purchase FROM purchase_history");
$purchase = mysqli_fetch_assoc($purchase_query)['total_purchase'] ?? 0;

$sell_query = mysqli_query($conn, "SELECT SUM(total_sale) AS total_sell FROM sell_history");
$sell = mysqli_fetch_assoc($sell_query)['total_sell'] ?? 0;

$profit = $sell - $purchase;
$profit_class = $profit >= 0 ? 'profit-positive' : 'profit-negative';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <h2>🛒 Retail Store</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="purchase.php">Purchase Product</a>
        <a href="sell.php">Sell Product</a>
        <a href="purchase_history.php">Purchase History</a>
        <a href="sell_history.php">Sell History</a>
        <a href="report.php" class="active">Report</a>
        <a href="logout.php" style="color: #ff6b6b;">Logout</a>
    </div>

    <div class="main-content">
        <div class="dashboard-container">
            <h2>📊 Final Report</h2>
            
            <div style="text-align: center; margin: 50px 0; font-size: 80px;">
                💰📈
            </div>

            <table style="max-width: 700px; margin: 0 auto;">
                <tr>
                    <th style="text-align: left; font-size: 20px; padding: 20px;">Total Purchase Cost</th>
                    <td style="font-size: 24px; font-weight: bold; color: #e74c3c; padding: 20px;">
                        <?= number_format($purchase, 2) ?> tk
                    </td>
                </tr>
                <tr>
                    <th style="text-align: left; font-size: 20px; padding: 20px;">Total Sell Amount</th>
                    <td style="font-size: 24px; font-weight: bold; color: #27ae60; padding: 20px;">
                        <?= number_format($sell, 2) ?> tk
                    </td>
                </tr>
                <tr style="background: <?= $profit >= 0 ? 'linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%)' : 'linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%)' ?>;">
                    <th style="text-align: left; font-size: 22px; padding: 25px;">Net Profit</th>
                    <td class="<?= $profit_class ?>" style="font-size: 30px; padding: 25px;">
                        <?= number_format($profit, 2) ?> tk
                    </td>
                </tr>
            </table>

            <p style="text-align:center; margin-top: 50px;">
                <a href="dashboard.php">⬅ Back to Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>