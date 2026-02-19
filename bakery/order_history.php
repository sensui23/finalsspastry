<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order History - Bread & Butter</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background:#fdf5e6; font-family: sans-serif; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #8d5524; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .status { color: #28a745; font-weight: bold; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: #5d4037;">📜 My Order History</h2>
        <p>Hello, <?php echo $user_name; ?>! Here are your purchases:</p>
        <a href="index.php" style="color: #d2691e; text-decoration:none;">← Back to Dashboard</a>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Pag-query sa records gikan sa orders table
                $sql = "SELECT orders.*, pastries.item_name 
                        FROM orders 
                        JOIN pastries ON orders.pastry_id = pastries.id 
                        WHERE orders.user_id = '$user_id' 
                        ORDER BY order_date DESC";
                
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . date('M d, Y', strtotime($row['order_date'])) . "</td>
                                <td><strong>{$row['item_name']}</strong></td>
                                <td>{$row['quantity']}</td>
                                <td>₱" . number_format($row['total_price'], 2) . "</td>
                                <td><span class='status'>{$row['status']}</span></td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding:20px;'>Wala pa kay history. <a href='index.php'>Palit na!</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>