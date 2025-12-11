<?php
session_start();
include 'db_connect.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid Password!";
        }
    } else {
        $error = "Email Not Found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Retail Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <?php if (!empty($_SESSION['msg'])) { 
            echo "<p class='msg'>{$_SESSION['msg']}</p>"; 
            unset($_SESSION['msg']); 
        } ?>
        <form method="POST" class="form-box">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <p style="text-align:center; margin-top: 15px;">
            No account? <a href="register.php">Register here</a>
        </p>
        <?php if (!empty($error)) echo "<p class='msg' style='background:#f8d7da;color:#721c24;'>$error</p>"; ?>
    </div>
</body>
</html>