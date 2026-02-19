<?php
session_start();
include('db_connect.php');
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Archive - Bread & Butter</title>
    <style>
        body { background: #fdfaf5; font-family: sans-serif; padding: 40px; }
        .box { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); max-width: 800px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #607d8b; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
<div class="box">
    <h2>📂 Archived Products</h2>
    <table>
        <thead><tr><th>Product</th><th>Price</th><th>Action</th></tr></thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM pastries WHERE bakery_id = '$user_id' AND status = 'Archived'");
            while($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['item_name']; ?></td>
                    <td>₱<?php echo number_format($row['price'], 2); ?></td>
                    <td><a href="restore_pastry.php?id=<?php echo $row['id']; ?>" style="color: #2e7d32; font-weight:bold; text-decoration:none;">Restore</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <br><a href="index.php" style="color: #8d5524;">← Back to Dashboard</a>
</div>
</body>
</html>