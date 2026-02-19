<?php
session_start();
include('db_connect.php');

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM pastries WHERE id = '$id'");
$p = $res->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['item_name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $new_stock = $p['stock'] + $_POST['added_stock']; // Logic to add to current stock

    $sql = "UPDATE pastries SET item_name='$name', price='$price', stock='$new_stock', description='$desc' WHERE id='$id'";
    if ($conn->query($sql)) { header("Location: index.php"); exit(); }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product Info</title>
    <style>
        body { background: #fdf5e6; font-family: sans-serif; display: flex; justify-content: center; padding: 50px; }
        .box { background: white; padding: 40px; border-radius: 20px; width: 450px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .stock-box { background: #fff8f0; padding: 15px; border-radius: 10px; border: 1px dashed #d2691e; margin-bottom: 20px; }
        input, textarea { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn { background: #8d5524; color: white; border: none; padding: 15px; width: 100%; border-radius: 10px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h2 style="text-align: center; color: #5d4037;">Edit Product Info</h2>
        <form method="POST">
            <label>Pastry Name</label><input type="text" name="item_name" value="<?php echo $p['item_name']; ?>">
            <label>Price (₱)</label><input type="number" step="0.01" name="price" value="<?php echo $p['price']; ?>">
            <div class="stock-box">
                <b>Current Stock: <?php echo $p['stock']; ?> pcs</b><br><br>
                <label>Add Additional Stock</label><input type="number" name="added_stock" value="0" min="0">
            </div>
            <label>Description</label><textarea name="description" rows="3"><?php echo $p['description']; ?></textarea>
            <button type="submit" name="update" class="btn">Update Product</button>
            <p style="text-align: center;"><a href="index.php" style="color: #d2691e; text-decoration:none;">Cancel</a></p>
        </form>
    </div>
</body>
</html>