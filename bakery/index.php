<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];

$cart_count = 0;
if ($user_role == 'customer') {
    $cart_res = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = '$user_id'");
    $cart_data = $cart_res->fetch_assoc();
    $cart_count = $cart_data['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bread & Butter - Dashboard</title>
    <style>
        :root { --primary: #8d5524; --secondary: #d2691e; --bg: #fdfaf5; --dark: #5d4037; }
        body { background-color: var(--bg); font-family: 'Segoe UI', sans-serif; margin: 0; color: var(--dark); }
        .navbar { background: white; padding: 15px 8%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
        .container { padding: 40px 8%; min-height: 70vh; }
        
        /* Customer Cards */
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; }
        .card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: 0.3s; border: 1px solid #eee; display: flex; flex-direction: column; }
        .card:hover { transform: translateY(-5px); }
        .card-img { width: 100%; height: 180px; object-fit: cover; }
        .card-body { padding: 15px; flex-grow: 1; display: flex; flex-direction: column; }
        
        /* Bakery Table */
        .bakery-table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        .bakery-table th { background: var(--primary); color: white; padding: 15px; text-align: left; }
        .bakery-table td { padding: 15px; border-bottom: 1px solid #eee; }

        footer { background: var(--dark); color: white; padding: 40px 8% 20px; margin-top: 50px; text-align: center; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" style="font-size: 1.5rem; text-decoration:none; color:var(--primary); font-weight:bold;">🥐 Bread & Butter</a>
    <div style="display: flex; gap: 20px; align-items: center;">
        <?php if($user_role == 'customer'): ?>
            <a href="cart.php" style="text-decoration:none; color:var(--dark);">🛒 Cart (<?php echo $cart_count; ?>)</a>
        <?php else: ?>
            <a href="sales_report.php" style="text-decoration:none; color:var(--dark);">📊 Reports</a>
            <a href="archive.php" style="text-decoration:none; color:var(--dark);">📂 Archive</a>
        <?php endif; ?>
        <a href="logout.php" style="color: #e74c3c; text-decoration:none;">Logout</a>
    </div>
</nav>

<div class="container">
    <h1 style="text-align:center;">Maayong Pag-abot, <?php echo $user_name; ?>!</h1>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2><?php echo ($user_role == 'bakery') ? "Inventory Management" : "Our Fresh Pastries"; ?></h2>
        <?php if($user_role == 'bakery'): ?>
            <a href="add_pastry.php" style="background:var(--secondary); color:white; padding:10px 20px; border-radius:8px; text-decoration:none;">+ Add Product</a>
        <?php endif; ?>
    </div>

    <?php if($user_role == 'customer'): ?>
        <div class="product-grid">
            <?php
            $sql = "SELECT pastries.*, users.full_name FROM pastries JOIN users ON pastries.bakery_id = users.id WHERE status = 'Active'";
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc()): ?>
                <div class="card">
                    <img src="uploads/<?php echo $row['image']; ?>" class="card-img">
                    <div class="card-body">
                        <small>🏪 <?php echo $row['full_name']; ?></small>
                        <h3 style="margin: 5px 0;"><?php echo $row['item_name']; ?></h3>
                        <p style="color: var(--secondary); font-weight: bold;">₱<?php echo number_format($row['price'], 2); ?></p>
                        <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" style="background:var(--primary); color:white; text-align:center; padding:10px; border-radius:10px; text-decoration:none; margin-top:auto;">Add to Cart</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <table class="bakery-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM pastries WHERE bakery_id = '$user_id' AND status = 'Active'";
                $res = $conn->query($sql);
                while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <img src="uploads/<?php echo $row['image']; ?>" width="40" height="40" style="border-radius:5px; vertical-align:middle; margin-right:10px;">
                            <b><?php echo $row['item_name']; ?></b>
                        </td>
                        <td>₱<?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo $row['stock']; ?> pcs</td>
                        <td>
                            <a href="edit_pastry.php?id=<?php echo $row['id']; ?>" style="color: #2196F3; text-decoration:none; margin-right:15px;">Edit</a>
                            <a href="delete_pastry.php?id=<?php echo $row['id']; ?>" style="color: #f44336; text-decoration:none;" onclick="return confirm('I-archive ni nimo?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; 2026 Bread & Butter System | Freshly Baked Daily</p>
</footer>
</body>
</html>