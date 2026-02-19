<?php
session_start(); // Sugdan ang session para ma-remember ang user kung naka-login na siya
include('db_connect.php');

$message = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // I-check kung ang email exist ba sa database
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // I-verify ang gi-hash nga password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['full_name'];

            // Redirect sa Landing Page (index.php) kung successful
            header("Location: index.php");
            exit();
        } else {
            $message = "<p class='error'>Sayop ang imong Password!</p>";
        }
    } else {
        $message = "<p class='error'>Wala makita ang maong Email!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bread & Butter</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .error { color: #e74c3c; background: #fdeaea; padding: 10px; border-radius: 5px; text-align: center; font-weight: bold; }
        h2 { text-align: center; color: #5d4037; }
    </style>
</head>
<body>

    <header>
        <h1>Bread & Butter Marketplace</h1>
    </header>

    <div class="login-container">
        <h2>Login to Your Account</h2>

        <?php echo $message; ?>

        <form action="login.php" method="POST">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="example@mail.com" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit" name="login" class="btn" style="width: 100%; margin-top: 20px;">Login</button>
        </form>

        <p style="text-align: center; margin-top: 15px;">
            Don't have an account yet? <a href="signup.php" style="color: #d2691e; font-weight: bold;">Sign Up here</a>
        </p>
    </div>

</body>
</html>