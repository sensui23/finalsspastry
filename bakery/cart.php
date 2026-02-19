<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart - Bread & Butter</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background:#fdf5e6; font-family: sans-serif; }
        .cart-container { max-width: 800px; margin: 50px auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f5e6ca; padding: 12px; text-align: left; color: #5d4037; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .grand-total { text-align: right; margin-top: 20px; font-size: 1.5rem; color: #d2691e; font-weight: bold; }
        .btn-checkout { background: #8d5524; color: white; padding: 15px 30px; border: none; border-radius: 10px; cursor: pointer; font-size: 1rem; float: right; text-decoration: none; }
    </style>
</head>
<body>
    <div class="cart-container">
        <h2 style="color: #5d4037;">🛒 My Shopping Cart</h2>
        <a href="index.php" style="color: #d2691e; text-decoration: none;">← Back to Dashboard</a>
        
        <table>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
            <?php
            $sql = "SELECT cart.*, pastries.item_name, pastries.price 
                    FROM cart 
                    JOIN pastries ON cart.pastry_id = pastries.id 
                    WHERE cart.user_id = '$user_id'";
            $result = $conn->query($sql);
            $grand_total = 0;

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $total = $row['price'] * $row['quantity'];
                    $grand_total += $total;
                    ?>
                    <tr>
                        <td><?php echo $row['item_name']; ?></td>
                        <td>₱<?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td>₱<?php echo number_format($total, 2); ?></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center; padding:30px;'>Empty cart.</td></tr>";
            }
            ?>
        </table>

        <?php if($grand_total > 0): ?>
            <div class="grand-total">Grand Total: ₱<?php echo number_format($grand_total, 2); ?></div>
            <div style="margin-top: 20px; overflow: hidden;">
                <a href="checkout.php" class="btn-checkout">Checkout Order</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>