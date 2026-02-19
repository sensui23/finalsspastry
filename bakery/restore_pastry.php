<?php
session_start();
include('db_connect.php');
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $bakery_id = $_SESSION['user_id'];
    $conn->query("UPDATE pastries SET status = 'Active' WHERE id = '$id' AND bakery_id = '$bakery_id'");
    header("Location: index.php?msg=restored");
}
?>