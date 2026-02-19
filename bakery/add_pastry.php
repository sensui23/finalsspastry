<?php
session_start();
include('db_connect.php');

if (isset($_POST['add_pastry'])) {
    $bakery_id = $_SESSION['user_id'];
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image = $_FILES['pastry_image']['name'];
    move_uploaded_file($_FILES['pastry_image']['tmp_name'], "uploads/" . $image);

    $sql = "INSERT INTO pastries (bakery_id, item_name, price, stock, status, image) 
            VALUES ('$bakery_id', '$item_name', '$price', '$stock', 'Active', '$image')";
    if ($conn->query($sql)) { header("Location: index.php"); exit(); }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <style>
        body { background: #fdf5e6; font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; }
        .box { background: white; padding: 30px; border-radius: 15px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; } /* Mao ni ang fixing sa spacing */
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { background: #8d5524; color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h2>Add New Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group"><label>Product Name</label><input type="text" name="item_name" required></div>
        <div class="form-group"><label>Price (₱)</label><input type="number" step="0.01" name="price" required></div>
        <div class="form-group"><label>Initial Stock</label><input type="number" name="stock" required></div>
        <div class="form-group"><label>Image</label><input type="file" name="pastry_image" required></div>
        <button type="submit" name="add_pastry" class="btn">Save Product</button>
    </form>
</div>
</body>
</html>