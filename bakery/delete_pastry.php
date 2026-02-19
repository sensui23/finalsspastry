<?php
session_start();
include('db_connect.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $bakery_id = $_SESSION['user_id'];

    // Usbon ang status sa product ngadto sa Archived
    $sql = "UPDATE pastries SET status = 'Archived' WHERE id = '$id' AND bakery_id = '$bakery_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?msg=archived");
    }
}
?>