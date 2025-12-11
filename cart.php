<?php
require_once 'config.php';
require_login();

$user_id = intval($_SESSION['user_id']);

// Get cart items
$sql = "SELECT c.id, c.quantity, m.id as menu_id, m.name, m.price, m.image_path 
        FROM cart c 
        JOIN menu_items m ON c.menu_item_id = m.id 
        WHERE c.user_id = $user_id 
        ORDER BY c.added_at DESC";

$cart_items = execute_query($sql);
$total = 0;
$item_count = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Keralan Kitchen</title>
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
        <h2 style="color: #ff4500; margin-bottom: 30px;">Shopping Cart</h2>

        <?php if ($cart_items && $cart_items->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($item = $cart_items->fetch_assoc()) {
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                        $item_count += $item['quantity'];
                        $cart_id = intval($item['id']);
                        $name = htmlspecialchars($item['name']);
                        $price = $item['price'];
                        $quantity = intval($item['quantity']);
                        ?>
                        <tr>
                            <td><?php echo $name; ?></td>
                            <td><?php echo format_price($price); ?></td>
                            <td>
                                <input type="number" value="<?php echo $quantity; ?>" min="1" max="100"
                                       onchange="updateCartQuantity(<?php echo $cart_id; ?>, this.value)">
                            </td>
                            <td><?php echo format_price($subtotal); ?></td>
                            <td>
                                <button class="btn btn-danger btn-small" onclick="removeFromCart(<?php echo $cart_id; ?>)">Remove</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>

            <div style="background: white; padding: 20px; border-radius: 10px; margin: 30px 0; text-align: right;">
                <h3 style="color: #ff4500; margin: 0 0 15px 0;">
                    Total Items: <?php echo $item_count; ?>
                </h3>
                <h2 style="color: #ff4500; margin: 15px 0;">
                    Total Amount: <?php echo format_price($total); ?>
                </h2>
                <div style="margin-top: 20px;">
                    <a href="menu.php" class="btn btn-secondary" style="margin-right: 10px;">Continue Shopping</a>
                    <a href="checkout.php" class="btn">Proceed to Checkout</a>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info" style="text-align: center;">
                <p>Your cart is empty!</p>
                <a href="menu.php" class="btn" style="margin-top: 15px;">Start Shopping</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
