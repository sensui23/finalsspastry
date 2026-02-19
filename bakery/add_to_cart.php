<?php
session_start();
include('db_connect.php');

// 1. Siguraduha nga naka-login ug Customer ang user
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'customer') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $user_id = $_SESSION['user_id'];
    $pastry_id = $_GET['id'];

    // 2. I-check kung naa na ba ang item sa cart para sa maong user
    $check_query = "SELECT * FROM cart WHERE user_id = '$user_id' AND pastry_id = '$pastry_id'";
    $check_result = $conn->query($check_query);
    
    if ($check_result && $check_result->num_rows > 0) {
        // Kung naa na, dugangan lang og +1 ang quantity
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id = '$user_id' AND pastry_id = '$pastry_id'");
    } else {
        // Kung wala pa, i-insert isip bag-ong entry
        $conn->query("INSERT INTO cart (user_id, pastry_id, quantity) VALUES ('$user_id', '$pastry_id', 1)");
    }
    
    // 3. I-redirect balik sa dashboard nga naay success message
    header("Location: index.php?msg=added");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>