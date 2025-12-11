<?php
require_once 'config.php';

// Get all menu items - store in array
$sql = "SELECT * FROM menu_items WHERE is_available = 1 ORDER BY category, name";
$menu_items_result = execute_query($sql);
$menu_items = [];
if ($menu_items_result) {
    while ($row = $menu_items_result->fetch_assoc()) {
        $menu_items[] = $row;
    }
}

// Get categories
$category_sql = "SELECT DISTINCT category FROM menu_items WHERE is_available = 1 ORDER BY category";
$categories = execute_query($category_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keralan Kitchen - Authentic Kerala Food Delivery</title>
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
            <?php if (is_logged_in()): ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                <a href="orders.php">My Orders</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="registration.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <!-- Welcome Section -->
        <div style="text-align: center; padding: 50px 20px; background: linear-gradient(135deg, #ffe6d1, #fff8f0); border-radius: 10px; margin: 30px 0;">
            <h1 style="color: #ff4500; font-size: 2.5rem; margin: 0;">Welcome to Keralan Kitchen</h1>
            <p style="font-size: 1.2rem; color: #666; margin: 15px 0;">
                Experience the authentic flavors of Kerala with our delicious traditional cuisine
            </p>
            <a href="menu.php" class="btn" style="margin-top: 20px;">Order Now</a>
        </div>

        <!-- Features Section -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 40px 0;">
            <div style="text-align: center; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #ff4500;">🚚 Fast Delivery</h3>
                <p>Get your food delivered hot and fresh within 30 minutes</p>
            </div>
            <div style="text-align: center; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #ff4500;">👨‍🍳 Fresh Ingredients</h3>
                <p>Prepared with authentic recipes and premium quality ingredients</p>
            </div>
            <div style="text-align: center; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #ff4500;">💳 Easy Payments</h3>
                <p>Multiple payment options including COD, UPI, and Online</p>
            </div>
        </div>

        <!-- Featured Menu Items -->
        <h2 style="text-align: center; color: #ff4500; margin-top: 50px;">Featured Menu Items</h2>
        <div class="menu-grid">
            <?php
            if (!empty($menu_items)) {
                $featured_count = 0;
                foreach ($menu_items as $item) {
                    if ($featured_count >= 6) break;
                    
                    $item_id = intval($item['id']);
                    $name = htmlspecialchars($item['name'] ?? 'Item');
                    $description = htmlspecialchars($item['description'] ?? '');
                    $price = floatval($item['price'] ?? 0);
                    $image = htmlspecialchars($item['image_path'] ?? 'images/placeholder.jpg');
                    $category = htmlspecialchars($item['category'] ?? 'Other');
                    ?>
                    <div class="menu-card" data-category="<?php echo $category; ?>">
                        <div style="height: 200px; width: 100%; background: linear-gradient(135deg, #ff6b6b, #ff8e53); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: bold;">🍲</div>
                        <div class="menu-card-content">
                            <h3><?php echo $name; ?></h3>
                            <p><?php echo $description; ?></p>
                            <div class="price"><?php echo format_price($price); ?></div>
                            <?php if (is_logged_in()): ?>
                                <button class="btn btn-small" onclick="addToCart(<?php echo $item_id; ?>, '<?php echo addslashes($name); ?>', <?php echo $price; ?>)" style="width: 100%;">Add to Cart</button>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-small" style="width: 100%; text-align: center; display: block;">Login to Order</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                    $featured_count++;
                }
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center;'>No menu items available</p>";
            }
            ?>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <a href="menu.php" class="btn">View Full Menu</a>
        </div>

        <!-- Categories Section -->
        <h2 style="text-align: center; color: #ff4500; margin-top: 50px;">Browse by Category</h2>
        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 15px; margin: 30px 0;">
            <button class="btn" onclick="filterByCategory('all')">All</button>
            <?php
            if ($categories) {
                while ($category = $categories->fetch_assoc()) {
                    $cat_name = htmlspecialchars($category['category']);
                    echo "<button class='btn' onclick=\"filterByCategory('$cat_name')\">$cat_name</button>";
                }
            }
            ?>
        </div>
    </div>

    <footer>
        <p>Email: info@keralankitchen.com | Phone: +91-9876543210</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
