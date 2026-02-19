<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'customer') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$transaction_id = "TRX-" . time() . "-" . $user_id; 

$cart_query = "SELECT cart.*, pastries.price, pastries.stock FROM cart JOIN pastries ON cart.pastry_id = pastries.id WHERE user_id = '$user_id'";
$cart_items = $conn->query($cart_query);

if ($cart_items && $cart_items->num_rows > 0) {
    while ($item = $cart_items->fetch_assoc()) {
        $p_id = $item['pastry_id'];
        $qty = $item['quantity'];
        $current_stock = $item['stock'];
        $subtotal = $item['price'] * $qty;

        // 1. I-save sa orders table
        $sql_order = "INSERT INTO orders (transaction_id, user_id, pastry_id, quantity, total_price) 
                      VALUES ('$transaction_id', '$user_id', '$p_id', '$qty', '$subtotal')";
        
        if($conn->query($sql_order)) {
            // 2. I-DEDUCT ang stock sa pastries table
            $new_stock = $current_stock - $qty;
            $conn->query("UPDATE pastries SET stock = '$new_stock' WHERE id = '$p_id'");
        }
    }

    $conn->query("DELETE FROM cart WHERE user_id = '$user_id'");
    header("Location: index.php?msg=success_order");
    exit();
} else {
    header("Location: cart.php?msg=empty");
    exit();
}
?>