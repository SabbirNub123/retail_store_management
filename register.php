<?php
session_start();
include 'db_connect.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $query = "INSERT INTO users (username, email, phone, password) VALUES ('$username', '$email', '$phone', '$password')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['msg'] = "Registration Successful! Please Login.";
        header("Location: login.php");
        exit;
    } else {
        $error = "Registration Failed! " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Retail Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Create Account</h2>
        <form method="POST" class="form-box">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Register</button>
        </form>
        <p style="text-align:center; margin-top: 15px;">
            Already have an account? <a href="login.php">Login here</a>
        </p>
        <?php if (!empty($error)) echo "<p class='msg' style='background:#f8d7da;color:#721c24;'>$error</p>"; ?>
    </div>
</body>
</html>