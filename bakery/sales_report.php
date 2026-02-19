<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'bakery') {
    header("Location: index.php");
    exit();
}

$bakery_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Report - Bread & Butter</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background:#fdf5e6; font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .report-container { max-width: 1100px; margin: auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #fdf8f0; padding: 20px; border-radius: 15px; text-align: center; border-bottom: 4px solid #8d5524; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #8d5524; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .status-pending { background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 5px; font-size: 0.8rem; }
        .status-completed { background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 5px; font-size: 0.8rem; }
        .btn-complete { background: #28a745; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 0.8rem; margin-right: 5px; }
        .btn-delete { background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 0.8rem; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="report-container">
        <a href="index.php" style="text-decoration:none; color:#8d5524; font-weight:bold;">← Back to Dashboard</a>
        <h2 style="color: #5d4037;">📊 Sales & Order Management</h2>

        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'updated'): ?>
                <div class="alert" style="background:#d4edda; color:#155724;">✅ Order status updated!</div>
            <?php elseif($_GET['msg'] == 'deleted'): ?>
                <div class="alert" style="background:#f8d7da; color:#721c24;">🗑️ Order has been deleted.</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php
        $stats_query = "SELECT SUM(orders.total_price) as total_revenue, COUNT(orders.id) as total_items 
                        FROM orders JOIN pastries ON orders.pastry_id = pastries.id 
                        WHERE pastries.bakery_id = '$bakery_id'";
        $stats = $conn->query($stats_query)->fetch_assoc();
        ?>

        <div class="stats-grid">
            <div class="stat-card"><h3>Total Earnings</h3><p>₱<?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></p></div>
            <div class="stat-card"><h3>Orders Received</h3><p><?php echo $stats['total_items'] ?? 0; ?></p></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT orders.*, pastries.item_name, users.full_name as customer_name 
                        FROM orders 
                        JOIN pastries ON orders.pastry_id = pastries.id 
                        JOIN users ON orders.user_id = users.id 
                        WHERE pastries.bakery_id = '$bakery_id' ORDER BY order_date DESC";
                $result = $conn->query($sql);

                while($row = $result->fetch_assoc()) {
                    $status_class = ($row['status'] == 'Completed') ? 'status-completed' : 'status-pending';
                    ?>
                    <tr>
                        <td><?php echo date('M d', strtotime($row['order_date'])); ?></td>
                        <td><?php echo $row['customer_name']; ?></td>
                        <td><strong><?php echo $row['item_name']; ?></strong></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td>₱<?php echo number_format($row['total_price'], 2); ?></td>
                        <td><span class="<?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                        <td>
                            <?php if($row['status'] == 'Pending'): ?>
                                <a href="update_status.php?id=<?php echo $row['id']; ?>&status=Completed" class="btn-complete">Done</a>
                            <?php endif; ?>
                            
                            <a href="delete_order.php?id=<?php echo $row['id']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>