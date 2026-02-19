<?php
session_start();
include('db_connect.php');

// Siguraduhon nga Bakery Owner ang nag-update
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'bakery') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $order_id = $_GET['id'];
    $new_status = $_GET['status'];

    // I-update ang status sa orders table
    $sql = "UPDATE orders SET status = '$new_status' WHERE id = '$order_id'";
    
    if ($conn->query($sql)) {
        header("Location: sales_report.php?msg=updated");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>