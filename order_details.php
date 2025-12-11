<?php
require_once 'config.php';
require_login();

$user_id = intval($_SESSION['user_id']);
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (empty($order_id)) {
    header("Location: orders.php");
    exit();
}

// Get order details
$sql = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = execute_query($sql);

if (!$order_result || $order_result->num_rows == 0) {
    header("Location: orders.php");
    exit();
}

$order = $order_result->fetch_assoc();

// Get order items
$items_sql = "SELECT oi.*, m.name FROM order_items oi 
             JOIN menu_items m ON oi.menu_item_id = m.id 
             WHERE oi.order_id = $order_id";
$order_items = execute_query($items_sql);

// Get payment info if exists
$payment_sql = "SELECT * FROM payments WHERE order_id = $order_id LIMIT 1";
$payment_result = execute_query($payment_sql);
$payment = $payment_result ? $payment_result->fetch_assoc() : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Keralan Kitchen</title>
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
            <a href="orders.php">My Orders</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <a href="orders.php" class="btn btn-secondary" style="margin-bottom: 20px;">← Back to Orders</a>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
            <!-- Order Details -->
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #ff4500; margin-top: 0;">Order #<?php echo $order['id']; ?></h3>
                
                <div style="border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <strong>Order Date:</strong>
                        <span><?php echo date('d-m-Y H:i', strtotime($order['order_date'])); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <strong>Status:</strong>
                        <span style="background: #ffc107; padding: 5px 10px; border-radius: 5px; color: white;">
                            <?php echo htmlspecialchars($order['status']); ?>
                        </span>
                    </div>
                </div>

                <h4 style="color: #ff4500;">Delivery Details</h4>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 5px;">
                    <p style="margin: 5px 0;"><strong>Address:</strong><br><?php echo htmlspecialchars($order['delivery_address']); ?></p>
                    <p style="margin: 5px 0;"><strong>Phone:</strong> <?php echo htmlspecialchars($order['contact_number']); ?></p>
                    <p style="margin: 5px 0;"><strong>Payment Mode:</strong> <?php echo htmlspecialchars($order['payment_mode']); ?></p>
                </div>

                <?php if ($payment): ?>
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                    <h4 style="color: #ff4500;">Payment Information</h4>
                    <p style="margin: 5px 0;"><strong>Transaction ID:</strong> <?php echo htmlspecialchars($payment['transaction_id']); ?></p>
                    <p style="margin: 5px 0;"><strong>Status:</strong> <span style="color: #28a745;">✓ <?php echo htmlspecialchars($payment['status']); ?></span></p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Order Items & Total -->
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #ff4500; margin-top: 0;">Order Items</h3>
                
                <div style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                    <?php
                    if ($order_items) {
                        while ($item = $order_items->fetch_assoc()) {
                            $name = htmlspecialchars($item['name']);
                            $qty = intval($item['quantity']);
                            $price = floatval($item['unit_price']);
                            $subtotal = floatval($item['subtotal']);
                            ?>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; padding: 8px 0; border-bottom: 1px dotted #eee;">
                                <div>
                                    <p style="margin: 0; font-weight: bold;"><?php echo $name; ?></p>
                                    <p style="margin: 5px 0 0 0; font-size: 0.9rem; color: #666;">
                                        <?php echo format_price($price); ?> × <?php echo $qty; ?>
                                    </p>
                                </div>
                                <strong><?php echo format_price($subtotal); ?></strong>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>

                <div style="margin-top: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Subtotal:</span>
                        <span><?php echo format_price($order['total_amount']); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span>Delivery Charge:</span>
                        <span style="color: #28a745;">FREE</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.2rem; padding-top: 10px; border-top: 2px solid #ff4500;">
                        <strong style="color: #ff4500;">Total:</strong>
                        <strong style="color: #ff4500;"><?php echo format_price($order['total_amount']); ?></strong>
                    </div>
                </div>

                <?php if (strtolower($order['status']) == 'delivered'): ?>
                <a href="feedback.php?order_id=<?php echo $order['id']; ?>" class="btn btn-secondary" style="width: 100%; text-align: center; margin-top: 20px;">Leave Feedback</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
