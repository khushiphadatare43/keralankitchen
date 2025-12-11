<?php
require_once 'config.php';
require_login();

$user_id = intval($_SESSION['user_id']);
$user_info = get_user_info($user_id);

// Get cart items and calculate total
$sql = "SELECT SUM(m.price * c.quantity) as total_amount, COUNT(c.id) as item_count, SUM(c.quantity) as total_qty
        FROM cart c 
        JOIN menu_items m ON c.menu_item_id = m.id 
        WHERE c.user_id = $user_id";

$result = execute_query($sql);
$cart_summary = $result ? $result->fetch_assoc() : ['total_amount' => 0, 'item_count' => 0, 'total_qty' => 0];

// If cart is empty, redirect back
if (empty($cart_summary['item_count']) || $cart_summary['item_count'] == 0) {
    header("Location: cart.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $delivery_address = sanitize($_POST['delivery_address']);
    $contact_number = sanitize($_POST['contact_number']);
    $payment_mode = sanitize($_POST['payment_mode']);
    
    // Validate input
    if (empty($delivery_address) || empty($contact_number) || empty($payment_mode)) {
        $error = "All fields are required!";
    } else if (!preg_match('/^[0-9]{10}$/', preg_replace('/[^\d]/', '', $contact_number))) {
        $error = "Please enter a valid 10-digit phone number!";
    } else {
        // Create order
        $total_amount = floatval($cart_summary['total_amount']);
        $order_date = date('Y-m-d H:i:s');
        
        $order_sql = "INSERT INTO orders (user_id, total_amount, status, delivery_address, contact_number, payment_mode, order_date)
                      VALUES ($user_id, $total_amount, 'Pending', '$delivery_address', '$contact_number', '$payment_mode', '$order_date')";
        
        if (execute_query($order_sql)) {
            $order_id = $GLOBALS['conn']->insert_id;
            
            // Get cart items and create order items
            $cart_items_sql = "SELECT c.id, c.quantity, m.id as menu_id, m.price 
                              FROM cart c 
                              JOIN menu_items m ON c.menu_item_id = m.id 
                              WHERE c.user_id = $user_id";
            
            $cart_items = execute_query($cart_items_sql);
            $order_items_success = true;
            
            while ($item = $cart_items->fetch_assoc()) {
                $menu_id = intval($item['menu_id']);
                $qty = intval($item['quantity']);
                $unit_price = floatval($item['price']);
                $subtotal = $unit_price * $qty;
                
                $item_sql = "INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, subtotal)
                            VALUES ($order_id, $menu_id, $qty, $unit_price, $subtotal)";
                
                if (!execute_query($item_sql)) {
                    $order_items_success = false;
                    break;
                }
            }
            
            if ($order_items_success) {
                // Clear cart
                execute_query("DELETE FROM cart WHERE user_id = $user_id");
                
                // Redirect to payment if online payment
                if ($payment_mode == 'Online Payment' || $payment_mode == 'UPI') {
                    header("Location: payment.php?order_id=$order_id");
                } else {
                    // Redirect to order confirmation
                    header("Location: order_confirmation.php?order_id=$order_id&payment=cod");
                }
                exit();
            } else {
                $error = "Error processing order items. Please try again!";
            }
        } else {
            $error = "Error creating order. Please try again!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Keralan Kitchen</title>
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
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
            <!-- Checkout Form -->
            <div class="form-container" style="max-width: none;">
                <h2>Checkout Details</h2>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="checkout.php">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" value="<?php echo htmlspecialchars($user_info['fullname']); ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($user_info['email']); ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="contact_number">Contact Number *</label>
                        <input type="text" id="contact_number" name="contact_number" required 
                               placeholder="Enter 10-digit phone number"
                               value="<?php echo htmlspecialchars($user_info['phone'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="delivery_address">Delivery Address *</label>
                        <textarea id="delivery_address" name="delivery_address" required 
                                  placeholder="Enter your complete delivery address">
<?php echo htmlspecialchars($user_info['address'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="payment_mode">Payment Mode *</label>
                        <select id="payment_mode" name="payment_mode" required>
                            <option value="">Select Payment Mode</option>
                            <option value="Cash on Delivery">Cash on Delivery (COD)</option>
                            <option value="UPI">UPI Payment</option>
                            <option value="Online Payment">Online Payment</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-secondary" style="width: 100%; padding: 15px;">Complete Order</button>
                </form>
            </div>

            <!-- Order Summary -->
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); height: fit-content;">
                <h3 style="color: #ff4500; margin-top: 0;">Order Summary</h3>
                
                <div style="border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Items in Cart:</span>
                        <strong><?php echo intval($cart_summary['item_count']); ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Total Quantity:</span>
                        <strong><?php echo intval($cart_summary['total_qty']); ?></strong>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span style="font-size: 1.1rem;">Subtotal:</span>
                    <strong style="font-size: 1.1rem;"><?php echo format_price($cart_summary['total_amount']); ?></strong>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span style="font-size: 0.95rem;">Delivery Charge:</span>
                    <strong style="color: #28a745;">FREE</strong>
                </div>

                <div style="display: flex; justify-content: space-between; padding-top: 15px; border-top: 2px solid #ff4500;">
                    <span style="font-size: 1.2rem; color: #ff4500;">Total Amount:</span>
                    <strong style="font-size: 1.5rem; color: #ff4500;"><?php echo format_price($cart_summary['total_amount']); ?></strong>
                </div>

                <a href="cart.php" class="btn btn-secondary" style="width: 100%; text-align: center; margin-top: 20px;">Back to Cart</a>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
