<?php
require_once 'config.php';

// Get all menu items
$sql = "SELECT * FROM menu_items WHERE is_available = 1 ORDER BY category, name";
$menu_items = execute_query($sql);

// Get search query if provided
$search = '';
if (isset($_GET['search'])) {
    $search = sanitize($_GET['search']);
}

// Get category filter if provided
$category_filter = '';
if (isset($_GET['category'])) {
    $category_filter = sanitize($_GET['category']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Keralan Kitchen</title>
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
                <a href="cart.php">Cart <span id="cart-count">(0)</span></a>
                <a href="orders.php">My Orders</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="registration.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <h2 style="color: #ff4500; text-align: center; margin-top: 30px;">South Indian Kerala Menu</h2>

        <!-- Search Bar -->
        <div style="text-align: center; margin: 30px 0;">
            <form method="GET" action="menu.php" style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <input type="text" id="search-input" name="search" placeholder="Search food..." 
                       value="<?php echo htmlspecialchars($search); ?>" style="min-width: 250px;">
                <select name="category" style="padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
                    <option value="">All Categories</option>
                    <option value="Breakfast" <?php echo $category_filter == 'Breakfast' ? 'selected' : ''; ?>>Breakfast</option>
                    <option value="Main Course" <?php echo $category_filter == 'Main Course' ? 'selected' : ''; ?>>Main Course</option>
                    <option value="Vegetarian" <?php echo $category_filter == 'Vegetarian' ? 'selected' : ''; ?>>Vegetarian</option>
                    <option value="Appetizer" <?php echo $category_filter == 'Appetizer' ? 'selected' : ''; ?>>Appetizer</option>
                    <option value="Beverage" <?php echo $category_filter == 'Beverage' ? 'selected' : ''; ?>>Beverage</option>
                    <option value="Dessert" <?php echo $category_filter == 'Dessert' ? 'selected' : ''; ?>>Dessert</option>
                </select>
                <button type="submit" class="btn btn-small">Filter</button>
            </form>
        </div>

        <!-- Menu Items Grid -->
        <div class="menu-grid">
            <?php
            if ($menu_items && $menu_items->num_rows > 0) {
                while ($item = $menu_items->fetch_assoc()) {
                    $item_id = intval($item['id']);
                    $name = htmlspecialchars($item['name'] ?? 'Item');
                    $description = htmlspecialchars($item['description'] ?? '');
                    $price = $item['price'] ?? 0;
                    $category = htmlspecialchars($item['category'] ?? 'Other');
                    $image = htmlspecialchars($item['image_path'] ?? 'images/placeholder.jpg');
                    
                    // Check if matches filters
                    $search_match = empty($search) || stripos($name, $search) !== false || stripos($description, $search) !== false;
                    $category_match = empty($category_filter) || $category == $category_filter;
                    
                    if ($search_match && $category_match):
                    ?>
                    <div class="menu-card" data-category="<?php echo $category; ?>">
                        <div style="height: 200px; width: 100%; background: linear-gradient(135deg, #ff6b6b, #ff8e53); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: bold;">🍲</div>
                        <div class="menu-card-content">
                            <h3><?php echo $name; ?></h3>
                            <p><?php echo $description; ?></p>
                            <div style="font-size: 0.85rem; color: #888; margin-bottom: 10px;">Category: <?php echo $category; ?></div>
                            <div class="price"><?php echo format_price($price); ?></div>
                            <?php if (is_logged_in()): ?>
                                <button class="btn" onclick="addToCart(<?php echo $item_id; ?>, '<?php echo $name; ?>', <?php echo $price; ?>)" style="width: 100%; text-align: center;">Add to Cart</button>
                            <?php else: ?>
                                <a href="login.php" class="btn" style="width: 100%; text-align: center; display: block;">Login to Order</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                    endif;
                }
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center;'>No menu items available</p>";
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
