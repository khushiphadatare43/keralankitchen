<?php
require_once 'config.php';
require_login();

$user_id = intval($_SESSION['user_id']);

// Get all orders for the user
$sql = "SELECT o.*, COUNT(oi.id) as item_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = $user_id 
        GROUP BY o.id
        ORDER BY o.order_date DESC";

$orders = execute_query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Keralan Kitchen</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>🍲 Keralan Kitchen</h1>
        <p>Authentic Kerala Food Delivery</p>
    </header>

    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="feedback.php">Feedback</a>
        <a href="contactus.php">Contact</a>
        <div class="nav-right">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
            <a href="cart.php">Cart</a>
            <a href="orders.php">My Orders</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2 style="color: #ff4500; margin-bottom: 30px;">My Orders</h2>

        <?php if ($orders && $orders->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date & Time</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($order = $orders->fetch_assoc()) {
                        $order_id = intval($order['id']);
                        $date = date('d-m-Y H:i', strtotime($order['order_date']));
                        $item_count = intval($order['item_count']);
                        $amount = floatval($order['total_amount']);
                        $status = htmlspecialchars($order['status']);
                        
                        // Color code for status
                        $status_color = '#ffc107';
                        if ($status == 'Delivered') $status_color = '#28a745';
                        if ($status == 'Cancelled') $status_color = '#dc3545';
                        ?>
                        <tr>
                            <td>#<?php echo $order_id; ?></td>
                            <td><?php echo $date; ?></td>
                            <td><?php echo $item_count; ?> item(s)</td>
                            <td><?php echo format_price($amount); ?></td>
                            <td>
                                <span style="background: <?php echo $status_color; ?>; padding: 5px 10px; border-radius: 5px; color: white;">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                            <td>
                                <a href="order_details.php?id=<?php echo $order_id; ?>" class="btn btn-small">View Details</a>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info" style="text-align: center;">
                <p>You haven't placed any orders yet!</p>
                <a href="menu.php" class="btn" style="margin-top: 15px;">Start Ordering</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
