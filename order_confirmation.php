<?php
require_once 'config.php';
require_login();

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$payment_type = isset($_GET['payment']) ? sanitize($_GET['payment']) : '';

if (empty($order_id)) {
    header("Location: orders.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Keralan Kitchen</title>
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
        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 700px; margin: 30px auto; text-align: center;">
            <div style="font-size: 3rem; color: #28a745; margin-bottom: 15px;">✓</div>
            <h2 style="color: #28a745; margin: 0 0 20px 0;">Order Confirmed!</h2>
            <p style="font-size: 1.1rem; color: #666;">Thank you for your order. Your delicious Kerala food is being prepared.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin: 30px 0;">
            <!-- Order Details -->
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #ff4500; margin-top: 0;">Order Details</h3>
                
                <div style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <strong>Order ID:</strong>
                        <span><?php echo $order['id']; ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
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

                <h4 style="color: #ff4500;">Delivery Information</h4>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
                    <p style="margin: 5px 0;"><strong>Address:</strong><br><?php echo htmlspecialchars($order['delivery_address']); ?></p>
                    <p style="margin: 5px 0;"><strong>Phone:</strong> <?php echo htmlspecialchars($order['contact_number']); ?></p>
                    <p style="margin: 5px 0;"><strong>Payment Mode:</strong> <?php echo htmlspecialchars($order['payment_mode']); ?></p>
                </div>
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
                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding: 8px 0;">
                                <span><?php echo $name; ?> x <?php echo $qty; ?></span>
                                <strong><?php echo format_price($subtotal); ?></strong>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>

                <div style="border-bottom: 1px solid #eee; padding: 10px 0; margin-bottom: 10px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span>Subtotal:</span>
                        <span><?php echo format_price($order['total_amount']); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Delivery Charge:</span>
                        <span style="color: #28a745;">FREE</span>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; font-size: 1.2rem;">
                    <strong style="color: #ff4500;">Total:</strong>
                    <strong style="color: #ff4500;"><?php echo format_price($order['total_amount']); ?></strong>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="text-align: center; margin: 30px 0;">
            <a href="orders.php" class="btn btn-secondary" style="margin-right: 10px;">View My Orders</a>
            <a href="menu.php" class="btn">Order More</a>
        </div>

        <!-- Expected Delivery Info -->
        <div style="background: #d1ecf1; border-left: 4px solid #0c5460; padding: 20px; border-radius: 5px; margin: 30px 0;">
            <h4 style="margin-top: 0; color: #0c5460;">Expected Delivery</h4>
            <p style="margin: 10px 0; color: #0c5460;">Your order will be delivered within <strong>30-45 minutes</strong> to the address provided.</p>
            <p style="margin: 0; color: #0c5460;">A delivery executive will contact you shortly with the live tracking details.</p>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
