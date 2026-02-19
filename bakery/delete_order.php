<?php
session_start();
include('db_connect.php');

// Siguraduhon nga Bakery Owner ang nag-delete
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'bakery') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $bakery_id = $_SESSION['user_id'];

    // I-delete lang ang order kung ang bakery_id nag-match sa produkto
    $sql = "DELETE orders FROM orders 
            JOIN pastries ON orders.pastry_id = pastries.id 
            WHERE orders.id = '$order_id' AND pastries.bakery_id = '$bakery_id'";
    
    if ($conn->query($sql)) {
        header("Location: sales_report.php?msg=deleted");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>