<?php
require_once 'config.php';

// Simple admin authentication - in production, create a separate admin_users table
$admin_password = 'admin123'; // Change this to a secure password
$is_admin = false;

// Check if admin is logged in
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    $is_admin = true;
} else if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $admin_password) {
        $_SESSION['admin'] = true;
        $is_admin = true;
    } else {
        $error = "Invalid admin password!";
    }
}

if (!$is_admin):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Keralan Kitchen</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>🍲 Keralan Kitchen - Admin Panel</h1>
        <p>Administrative Dashboard</p>
    </header>

    <div class="container">
        <div class="form-container" style="max-width: 400px;">
            <h2>Admin Login</h2>
            <?php if (!empty($error) ?? false): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label for="admin_password">Admin Password</label>
                    <input type="password" id="admin_password" name="admin_password" required placeholder="Enter admin password">
                </div>
                <button type="submit" class="btn btn-secondary" style="width: 100%;">Login</button>
            </form>
            <p style="text-align: center; margin-top: 20px;">
                <a href="index.php" style="color: #ff4500; text-decoration: none;">Back to Home</a>
            </p>
        </div>
    </div>
</body>
</html>
<?php
    exit;
endif;

// Admin is logged in - show dashboard
$action = isset($_GET['action']) ? sanitize($_GET['action']) : 'dashboard';

// Update order status
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_order'])) {
    $order_id = intval($_POST['order_id']);
    $status = sanitize($_POST['status']);
    $update_sql = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    execute_query($update_sql);
    header("Location: admin.php?action=orders");
    exit;
}

// Get statistics
$users_sql = "SELECT COUNT(*) as total FROM users";
$orders_sql = "SELECT COUNT(*) as total, SUM(total_amount) as revenue FROM orders";
$feedback_sql = "SELECT COUNT(*) as total, AVG(rating) as avg_rating FROM feedback";

$users_result = execute_query($users_sql)->fetch_assoc();
$orders_result = execute_query($orders_sql)->fetch_assoc();
$feedback_result = execute_query($feedback_sql)->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Keralan Kitchen</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>🍲 Keralan Kitchen - Admin Panel</h1>
        <p>Administrative Dashboard</p>
    </header>

    <nav>
        <a href="admin.php?action=dashboard">Dashboard</a>
        <a href="admin.php?action=menu">Menu Management</a>
        <a href="admin.php?action=orders">Orders</a>
        <a href="admin.php?action=users">Users</a>
        <a href="admin.php?action=feedback">Feedback</a>
        <a href="admin.php?action=messages">Messages</a>
        <a href="admin.php?action=database" style="color: #ff6b6b;">Database</a>
        <div class="nav-right">
            <a href="admin.php?action=logout" class="btn btn-danger btn-small">Logout</a>
        </div>
    </nav>

    <div class="container">
        <?php if ($action === 'logout'):
            unset($_SESSION['admin']);
            header("Location: index.php");
            exit;
        endif; ?>

        <?php if ($action === 'database'): ?>
        <!-- Database Management -->
        <h2 style="color: #ff4500; margin-top: 30px;">Database Management</h2>
        
        <div style="background: #fff3cd; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #ffc107;">
            <strong>⚠️ Warning:</strong> These operations will permanently modify your database. Please back up your data before proceeding!
        </div>
        
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px;">
            <h3>Clear All Data</h3>
            <form method="POST" onsubmit="return confirm('Are you absolutely sure? This will delete ALL orders, users, feedback, and messages. This action cannot be undone!');">
                <p>This will clear the following tables:</p>
                <ul>
                    <li>✗ All Orders and Order Items</li>
                    <li>✗ All Payments</li>
                    <li>✗ All Users</li>
                    <li>✗ All Feedback</li>
                    <li>✗ All Contact Messages</li>
                    <li>✗ All Cart Items</li>
                    <li>✓ Menu Items will be preserved</li>
                </ul>
                <button type="submit" name="clear_database" class="btn btn-danger" style="background-color: #dc3545; padding: 10px 20px; font-size: 1rem;">Clear All Data</button>
            </form>
        </div>

        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3>Reset Menu Items</h3>
            <form method="POST" onsubmit="return confirm('Reset all menu items to default 12 items?');">
                <p>This will delete all custom menu items and restore the original 12 sample items.</p>
                <button type="submit" name="reset_menu" class="btn btn-secondary">Reset Menu Items</button>
            </form>
        </div>

        <?php
        // Handle clear database
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['clear_database'])) {
            $tables = ['cart', 'order_items', 'payments', 'orders', 'feedback', 'contact_messages', 'users'];
            foreach ($tables as $table) {
                execute_query("DELETE FROM $table");
            }
            echo "<div class='alert alert-success' style='margin-top: 20px;'>✓ All data cleared successfully (Menu items preserved)</div>";
        }

        // Handle reset menu
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_menu'])) {
            execute_query("DELETE FROM menu_items");
            $sample_items = [
                "('Appam', 'Soft and fluffy rice cake served with stew', 80, 'Breakfast', 'images/appam.jpg', 1)",
                "('Puttu & Kadala', 'Steamed rice cake with chickpea curry', 120, 'Breakfast', 'images/puttu.jpg', 1)",
                "('Dosa', 'Crispy rice and lentil crepe with sambar and chutney', 100, 'Breakfast', 'images/dosa.jpg', 1)",
                "('Idli', 'Steamed rice cake with sambar and coconut chutney', 60, 'Breakfast', 'images/idli.jpg', 1)",
                "('Biryani', 'Fragrant rice dish with meat and spices', 250, 'Main Course', 'images/biryani.jpg', 1)",
                "('Chicken Curry', 'Tender chicken in rich spiced curry', 200, 'Main Course', 'images/chicken_curry.jpg', 1)",
                "('Fish Curry', 'Fresh fish in coconut and spiced gravy', 220, 'Main Course', 'images/fish_curry.jpg', 1)",
                "('Vegetable Stew', 'Mixed vegetables in coconut milk', 150, 'Vegetarian', 'images/veg_stew.jpg', 1)",
                "('Samosa', 'Crispy pastry with spiced potato filling', 40, 'Appetizer', 'images/samosa.jpg', 1)",
                "('Pakora', 'Fried vegetable fritters', 60, 'Appetizer', 'images/pakora.jpg', 1)",
                "('Mango Lassi', 'Refreshing mango yogurt drink', 80, 'Beverage', 'images/mango_lassi.jpg', 1)",
                "('Gulab Jamun', 'Sweet fried milk solids in sugar syrup', 100, 'Dessert', 'images/gulab_jamun.jpg', 1)"
            ];
            foreach ($sample_items as $item) {
                execute_query("INSERT INTO menu_items (name, description, price, category, image_path, is_available) VALUES $item");
            }
            echo "<div class='alert alert-success' style='margin-top: 20px;'>✓ Menu items reset to default 12 items</div>";
        }
        ?>

        <?php elseif ($action === 'dashboard'): ?>
        <!-- Dashboard -->
        <h2 style="color: #ff4500; margin-top: 30px;">Dashboard</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0;">
            <div style="background: #e3f2fd; padding: 20px; border-radius: 10px; border-left: 4px solid #2196f3;">
                <h3 style="margin-top: 0; color: #2196f3;">Total Users</h3>
                <p style="font-size: 2.5rem; margin: 0; color: #2196f3; font-weight: bold;"><?php echo $users_result['total']; ?></p>
            </div>
            <div style="background: #e8f5e9; padding: 20px; border-radius: 10px; border-left: 4px solid #4caf50;">
                <h3 style="margin-top: 0; color: #4caf50;">Total Orders</h3>
                <p style="font-size: 2.5rem; margin: 0; color: #4caf50; font-weight: bold;"><?php echo $orders_result['total']; ?></p>
            </div>
            <div style="background: #fff3e0; padding: 20px; border-radius: 10px; border-left: 4px solid #ff9800;">
                <h3 style="margin-top: 0; color: #ff9800;">Total Revenue</h3>
                <p style="font-size: 2.5rem; margin: 0; color: #ff9800; font-weight: bold;"><?php echo format_price($orders_result['revenue']); ?></p>
            </div>
            <div style="background: #fce4ec; padding: 20px; border-radius: 10px; border-left: 4px solid #e91e63;">
                <h3 style="margin-top: 0; color: #e91e63;">Avg. Rating</h3>
                <p style="font-size: 2.5rem; margin: 0; color: #e91e63; font-weight: bold;">
                    <?php echo number_format($feedback_result['avg_rating'] ?? 0, 2); ?> ⭐
                </p>
            </div>
        </div>

        <?php elseif ($action === 'orders'): ?>
        <!-- Orders Management -->
        <h2 style="color: #ff4500; margin-top: 30px;">All Orders</h2>
        
        <?php
        $orders = execute_query("SELECT o.*, u.fullname, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC");
        ?>
        
        <?php if ($orders && $orders->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($order['email']); ?></td>
                    <td><?php echo format_price($order['total_amount']); ?></td>
                    <td><?php echo date('d-m-Y H:i', strtotime($order['order_date'])); ?></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <select name="status" style="padding: 5px; border-radius: 3px;">
                                <option value="Pending" <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Confirmed" <?php echo $order['status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="Processing" <?php echo $order['status'] == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="Out for Delivery" <?php echo $order['status'] == 'Out for Delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                                <option value="Delivered" <?php echo $order['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="Cancelled" <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_order" class="btn btn-small">Update</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info">No orders found</div>
        <?php endif; ?>

        <?php elseif ($action === 'users'): ?>
        <!-- Users Management -->
        <h2 style="color: #ff4500; margin-top: 30px;">All Users</h2>
        
        <?php
        $users = execute_query("SELECT * FROM users ORDER BY created_at DESC");
        ?>
        
        <?php if ($users && $users->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Registered Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['phone']); ?></td>
                    <td><?php echo htmlspecialchars($user['city']); ?></td>
                    <td><?php echo date('d-m-Y', strtotime($user['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info">No users found</div>
        <?php endif; ?>

        <?php elseif ($action === 'menu'): ?>
        <!-- Menu Management -->
        <h2 style="color: #ff4500; margin-top: 30px;">Menu Management</h2>
        
        <!-- Add New Menu Item Form -->
        <div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3>Add New Menu Item</h3>
            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="name">Item Name</label>
                        <input type="text" id="name" name="name" required placeholder="e.g., Biryani">
                    </div>
                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" id="price" name="price" step="0.01" required placeholder="e.g., 250">
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Breakfast">Breakfast</option>
                            <option value="Main Course">Main Course</option>
                            <option value="Vegetarian">Vegetarian</option>
                            <option value="Appetizer">Appetizer</option>
                            <option value="Beverage">Beverage</option>
                            <option value="Dessert">Dessert</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="image_path">Select Image</label>
                        <select id="image_path" name="image_path" required style="padding: 8px; border-radius: 5px;">
                            <option value="">-- Select Image --</option>
                            <option value="images/appam.jpg">🥞 Appam</option>
                            <option value="images/puttu.jpg">🍲 Puttu & Kadala</option>
                            <option value="images/dosa.jpg">🥘 Dosa</option>
                            <option value="images/idli.jpg">⚪ Idli</option>
                            <option value="images/biryani.jpg">🍚 Biryani</option>
                            <option value="images/chicken_curry.jpg">🍗 Chicken Curry</option>
                            <option value="images/fish_curry.jpg">🐟 Fish Curry</option>
                            <option value="images/veg_stew.jpg">🥘 Veg Stew</option>
                            <option value="images/samosa.jpg">📐 Samosa</option>
                            <option value="images/pakora.jpg">🍟 Pakora</option>
                            <option value="images/mango_lassi.jpg">🥤 Mango Lassi</option>
                            <option value="images/gulab_jamun.jpg">🍪 Gulab Jamun</option>
                            <option value="">-- Or Enter Custom Path --</option>
                        </select>
                        <input type="text" id="image_path_custom" name="image_path_custom" placeholder="Or type custom path: images/item.jpg" style="margin-top: 8px; padding: 8px; border-radius: 5px; width: 100%; border: 1px solid #ddd;">
                    </div>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" required placeholder="Describe the dish..."></textarea>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_available" value="1" checked>
                        Available for Order
                    </label>
                </div>
                <button type="submit" name="add_menu_item" class="btn">Add Menu Item</button>
            </form>
        </div>

        <?php
        // Handle add menu item
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_menu_item'])) {
            $name = sanitize($_POST['name']);
            $description = sanitize($_POST['description']);
            $price = floatval($_POST['price']);
            $category = sanitize($_POST['category']);
            
            // Use custom path if provided, otherwise use dropdown selection
            $image_path = !empty($_POST['image_path_custom']) ? sanitize($_POST['image_path_custom']) : sanitize($_POST['image_path']);
            $is_available = isset($_POST['is_available']) ? 1 : 0;
            
            $insert_sql = "INSERT INTO menu_items (name, description, price, category, image_path, is_available) 
                          VALUES ('$name', '$description', $price, '$category', '$image_path', $is_available)";
            execute_query($insert_sql);
            echo "<div class='alert alert-success'>Menu item added successfully!</div>";
        }

        // Handle delete menu item
        if (isset($_GET['delete_id'])) {
            $delete_id = intval($_GET['delete_id']);
            $delete_sql = "DELETE FROM menu_items WHERE id = $delete_id";
            execute_query($delete_sql);
            header("Location: admin.php?action=menu");
            exit;
        }

        // Handle update menu item
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_menu_item'])) {
            $item_id = intval($_POST['item_id']);
            $name = sanitize($_POST['name']);
            $description = sanitize($_POST['description']);
            $price = floatval($_POST['price']);
            $category = sanitize($_POST['category']);
            
            // Use custom path if provided, otherwise use dropdown selection
            $image_path = !empty($_POST['image_path_custom']) ? sanitize($_POST['image_path_custom']) : sanitize($_POST['image_path']);
            $is_available = isset($_POST['is_available']) ? 1 : 0;
            
            $update_sql = "UPDATE menu_items SET name='$name', description='$description', price=$price, 
                          category='$category', image_path='$image_path', is_available=$is_available 
                          WHERE id=$item_id";
            execute_query($update_sql);
            echo "<div class='alert alert-success'>Menu item updated successfully!</div>";
        }
        ?>
        
        <!-- All Menu Items -->
        <h3 style="margin-top: 30px;">All Menu Items</h3>
        
        <?php
        $menu_items = execute_query("SELECT * FROM menu_items ORDER BY category, name");
        ?>
        
        <?php if ($menu_items && $menu_items->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $menu_items->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $item['id']; ?></td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo htmlspecialchars($item['category']); ?></td>
                    <td><?php echo format_price($item['price']); ?></td>
                    <td><?php echo htmlspecialchars(substr($item['description'], 0, 30)); ?>...</td>
                    <td><small><?php echo htmlspecialchars($item['image_path']); ?></small></td>
                    <td><?php echo $item['is_available'] ? '<span style="color: green;">✓ Available</span>' : '<span style="color: red;">✗ Unavailable</span>'; ?></td>
                    <td>
                        <a href="admin.php?action=menu&edit_id=<?php echo $item['id']; ?>" class="btn btn-small">Edit</a>
                        <a href="admin.php?action=menu&delete_id=<?php echo $item['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info">No menu items found</div>
        <?php endif; ?>

        <!-- Edit Menu Item Modal -->
        <?php
        if (isset($_GET['edit_id'])) {
            $edit_id = intval($_GET['edit_id']);
            $edit_item = execute_query("SELECT * FROM menu_items WHERE id = $edit_id")->fetch_assoc();
            
            if ($edit_item):
        ?>
        <div style="background: white; padding: 20px; border-radius: 10px; margin-top: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3>Edit Menu Item</h3>
            <form method="POST">
                <input type="hidden" name="item_id" value="<?php echo $edit_item['id']; ?>">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="edit_name">Item Name</label>
                        <input type="text" id="edit_name" name="name" required value="<?php echo htmlspecialchars($edit_item['name']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="edit_price">Price</label>
                        <input type="number" id="edit_price" name="price" step="0.01" required value="<?php echo $edit_item['price']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="edit_category">Category</label>
                        <select id="edit_category" name="category" required>
                            <option value="Breakfast" <?php echo $edit_item['category'] == 'Breakfast' ? 'selected' : ''; ?>>Breakfast</option>
                            <option value="Main Course" <?php echo $edit_item['category'] == 'Main Course' ? 'selected' : ''; ?>>Main Course</option>
                            <option value="Vegetarian" <?php echo $edit_item['category'] == 'Vegetarian' ? 'selected' : ''; ?>>Vegetarian</option>
                            <option value="Appetizer" <?php echo $edit_item['category'] == 'Appetizer' ? 'selected' : ''; ?>>Appetizer</option>
                            <option value="Beverage" <?php echo $edit_item['category'] == 'Beverage' ? 'selected' : ''; ?>>Beverage</option>
                            <option value="Dessert" <?php echo $edit_item['category'] == 'Dessert' ? 'selected' : ''; ?>>Dessert</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_image_path">Select Image</label>
                        <select id="edit_image_path" name="image_path" style="padding: 8px; border-radius: 5px;">
                            <option value="">-- Select Image --</option>
                            <option value="images/appam.jpg" <?php echo $edit_item['image_path'] == 'images/appam.jpg' ? 'selected' : ''; ?>>🥞 Appam</option>
                            <option value="images/puttu.jpg" <?php echo $edit_item['image_path'] == 'images/puttu.jpg' ? 'selected' : ''; ?>>🍲 Puttu & Kadala</option>
                            <option value="images/dosa.jpg" <?php echo $edit_item['image_path'] == 'images/dosa.jpg' ? 'selected' : ''; ?>>🥘 Dosa</option>
                            <option value="images/idli.jpg" <?php echo $edit_item['image_path'] == 'images/idli.jpg' ? 'selected' : ''; ?>>⚪ Idli</option>
                            <option value="images/biryani.jpg" <?php echo $edit_item['image_path'] == 'images/biryani.jpg' ? 'selected' : ''; ?>>🍚 Biryani</option>
                            <option value="images/chicken_curry.jpg" <?php echo $edit_item['image_path'] == 'images/chicken_curry.jpg' ? 'selected' : ''; ?>>🍗 Chicken Curry</option>
                            <option value="images/fish_curry.jpg" <?php echo $edit_item['image_path'] == 'images/fish_curry.jpg' ? 'selected' : ''; ?>>🐟 Fish Curry</option>
                            <option value="images/veg_stew.jpg" <?php echo $edit_item['image_path'] == 'images/veg_stew.jpg' ? 'selected' : ''; ?>>🥘 Veg Stew</option>
                            <option value="images/samosa.jpg" <?php echo $edit_item['image_path'] == 'images/samosa.jpg' ? 'selected' : ''; ?>>📐 Samosa</option>
                            <option value="images/pakora.jpg" <?php echo $edit_item['image_path'] == 'images/pakora.jpg' ? 'selected' : ''; ?>>🍟 Pakora</option>
                            <option value="images/mango_lassi.jpg" <?php echo $edit_item['image_path'] == 'images/mango_lassi.jpg' ? 'selected' : ''; ?>>🥤 Mango Lassi</option>
                            <option value="images/gulab_jamun.jpg" <?php echo $edit_item['image_path'] == 'images/gulab_jamun.jpg' ? 'selected' : ''; ?>>🍪 Gulab Jamun</option>
                            <option value="">-- Or Enter Custom Path --</option>
                        </select>
                        <input type="text" id="edit_image_path_custom" name="image_path_custom" placeholder="Or type custom path: images/item.jpg" value="<?php echo htmlspecialchars($edit_item['image_path']); ?>" style="margin-top: 8px; padding: 8px; border-radius: 5px; width: 100%; border: 1px solid #ddd;">
                    </div>
                </div>
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" rows="3" required><?php echo htmlspecialchars($edit_item['description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_available" value="1" <?php echo $edit_item['is_available'] ? 'checked' : ''; ?>>
                        Available for Order
                    </label>
                </div>
                <button type="submit" name="update_menu_item" class="btn">Update Menu Item</button>
                <a href="admin.php?action=menu" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
        <?php
            endif;
        }
        ?>

        <?php elseif ($action === 'feedback'): ?>
        <!-- Feedback Management -->
        <h2 style="color: #ff4500; margin-top: 30px;">Customer Feedback</h2>
        
        <?php
        $feedback = execute_query("SELECT f.*, u.fullname, o.id as order_id FROM feedback f LEFT JOIN users u ON f.user_id = u.id LEFT JOIN orders o ON f.order_id = o.id ORDER BY f.created_at DESC");
        ?>
        
        <?php if ($feedback && $feedback->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Order ID</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fb = $feedback->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($fb['fullname'] ?? 'Anonymous'); ?></td>
                    <td><?php echo !empty($fb['order_id']) ? '#' . $fb['order_id'] : 'N/A'; ?></td>
                    <td><?php echo str_repeat('⭐', intval($fb['rating'])); ?></td>
                    <td><?php echo htmlspecialchars(substr($fb['comment'], 0, 50)); ?>...</td>
                    <td><?php echo date('d-m-Y H:i', strtotime($fb['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info">No feedback found</div>
        <?php endif; ?>

        <?php elseif ($action === 'messages'): ?>
        <!-- Messages Management -->
        <h2 style="color: #ff4500; margin-top: 30px;">Contact Messages</h2>
        
        <?php
        $messages = execute_query("SELECT * FROM contact_messages ORDER BY created_at DESC");
        ?>
        
        <?php if ($messages && $messages->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($msg = $messages->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($msg['name']); ?></td>
                    <td><?php echo htmlspecialchars($msg['email']); ?></td>
                    <td><?php echo htmlspecialchars($msg['phone']); ?></td>
                    <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                    <td><?php echo htmlspecialchars(substr($msg['message'], 0, 30)); ?>...</td>
                    <td><?php echo date('d-m-Y H:i', strtotime($msg['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($msg['status']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info">No messages found</div>
        <?php endif; ?>

        <?php endif; ?>
    </div>

    <footer>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
