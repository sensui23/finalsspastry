<?php 
// 1. Connection sa database
include('db_connect.php'); 

$message = ""; 

if(isset($_POST['register'])){
    // 2. Pagkuha sa data gikan sa form (gi-fix na ang mysqli_real_escape_string)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // 3. Pag-encrypt sa password para sa security
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $role = $_POST['role'];

    // 4. SQL Command para i-save sa database
    $sql = "INSERT INTO users (full_name, email, password, role) VALUES ('$name', '$email', '$pass', '$role')";

    if ($conn->query($sql) === TRUE) {
        $message = "<p class='success'>Registration successful! <a href='login.php'>Login here</a></p>";
    } else {
        $message = "<p class='error'>Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Bread & Butter</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS para sa feedback messages */
        .success { color: #2ecc71; background: #e8f8f0; padding: 10px; border-radius: 5px; text-align: center; font-weight: bold; }
        .error { color: #e74c3c; background: #fdeaea; padding: 10px; border-radius: 5px; text-align: center; font-weight: bold; }
        
        .signup-container {
            max-width: 400px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #5d4037; }
    </style>
</head>
<body>

    <header>
        <h1>Bread & Butter Marketplace</h1>
    </header>

    <div class="signup-container">
        <h2>Create an Account</h2>
        
        <?php echo $message; ?>

        <form action="signup.php" method="POST">
            <label>Full Name / Bakery Name</label>
            <input type="text" name="name" placeholder="Enter your name or shop name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="example@mail.com" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Create a password" required>

            <label>Register as:</label>
            <select name="role">
                <option value="customer">Customer</option>
                <option value="bakery">Bakery Owner</option>
            </select>

            <button type="submit" name="register" class="btn" style="width: 100%; margin-top: 20px;">Sign Up</button>
        </form>

        <p style="text-align: center; margin-top: 15px;">
            Already have an account? <a href="login.php" style="color: #d2691e; font-weight: bold;">Login here</a>
        </p>
    </div>

</body>
</html>