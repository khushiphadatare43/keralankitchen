<?php
require_once 'config.php';
require_login();

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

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
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_mode = sanitize($_POST['payment_mode']);
    $transaction_id = sanitize($_POST['transaction_id']);
    
    // Validate input
    if (empty($payment_mode) || empty($transaction_id)) {
        $error = "All fields are required!";
    } else {
        // Insert payment record
        $amount = floatval($order['total_amount']);
        $payment_date = date('Y-m-d H:i:s');
        
        $payment_sql = "INSERT INTO payments (order_id, user_id, amount, payment_mode, transaction_id, payment_date, status)
                       VALUES ($order_id, $user_id, $amount, '$payment_mode', '$transaction_id', '$payment_date', 'Completed')";
        
        if (execute_query($payment_sql)) {
            // Update order status
            $update_sql = "UPDATE orders SET status = 'Confirmed' WHERE id = $order_id";
            execute_query($update_sql);
            
            // Redirect to confirmation
            header("Location: order_confirmation.php?order_id=$order_id&payment=online");
            exit();
        } else {
            $error = "Error processing payment. Please try again!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Keralan Kitchen</title>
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
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
            <!-- Payment Form -->
            <div class="form-container" style="max-width: none;">
                <h2>Complete Payment</h2>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="payment.php?order_id=<?php echo $order_id; ?>">
                    <div class="form-group">
                        <label for="payment_mode">Select Payment Method *</label>
                        <select id="payment_mode" name="payment_mode" required>
                            <option value="">Select Payment Method</option>
                            <option value="UPI">UPI Payment</option>
                            <option value="Debit Card">Debit Card</option>
                            <option value="Credit Card">Credit Card</option>
                            <option value="Net Banking">Net Banking</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="transaction_id">Transaction ID / Reference Number *</label>
                        <input type="text" id="transaction_id" name="transaction_id" required 
                               placeholder="Enter transaction ID from payment gateway">
                    </div>

                    <div class="alert alert-info">
                        <strong>Note:</strong> This is a demo payment page. In a real implementation, integrate with payment gateways like Razorpay, PayPal, or Stripe.
                    </div>

                    <button type="submit" class="btn btn-secondary" style="width: 100%; padding: 15px;">Complete Payment</button>
                </form>
            </div>

            <!-- Order Summary -->
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); height: fit-content;">
                <h3 style="color: #ff4500; margin-top: 0;">Payment Summary</h3>
                
                <div style="border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Order ID:</span>
                        <strong><?php echo $order['id']; ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Order Date:</span>
                        <strong><?php echo date('d-m-Y H:i', strtotime($order['order_date'])); ?></strong>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid #eee;">
                    <span style="font-size: 1.1rem;">Amount to Pay:</span>
                    <strong style="font-size: 1.3rem; color: #ff4500;"><?php echo format_price($order['total_amount']); ?></strong>
                </div>

                <div style="background: #fff3cd; border-left: 4px solid #856404; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
                    <p style="margin: 0; color: #856404;">Please ensure the transaction ID is correct before submitting.</p>
                </div>

                <a href="checkout.php" class="btn btn-secondary" style="width: 100%; text-align: center;">Back to Checkout</a>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
