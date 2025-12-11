<?php
require_once 'config.php';

$error = '';
$success = '';
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $rating = intval($_POST['rating']);
    $comment = sanitize($_POST['comment']);
    
    // Validate input
    if (empty($name) || empty($email) || empty($rating) || empty($comment)) {
        $error = "All fields are required!";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else if ($rating < 1 || $rating > 5) {
        $error = "Rating must be between 1 and 5!";
    } else {
        // Insert feedback
        $user_id = is_logged_in() ? intval($_SESSION['user_id']) : 'NULL';
        $order_id_val = ($order_id > 0) ? $order_id : 'NULL';
        
        $sql = "INSERT INTO feedback (user_id, order_id, rating, comment) 
                VALUES ($user_id, $order_id_val, $rating, '$comment')";
        
        if (execute_query($sql)) {
            $success = "Thank you for your feedback! We appreciate your review.";
        } else {
            $error = "Error submitting feedback. Please try again!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Keralan Kitchen</title>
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
        <div class="form-container" style="max-width: 700px;">
            <h2 style="text-align: center; color: #ff4500;">Share Your Feedback</h2>
            <p style="text-align: center; color: #666;">We value your feedback and suggestions to improve our service!</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="feedback.php">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" required placeholder="Enter your full name" 
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : (is_logged_in() ? htmlspecialchars($_SESSION['user_name']) : ''); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : (is_logged_in() ? htmlspecialchars($_SESSION['user_email']) : ''); ?>">
                </div>

                <?php if ($order_id > 0): ?>
                <div class="form-group">
                    <label>Order ID</label>
                    <input type="text" value="Order #<?php echo $order_id; ?>" readonly>
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="rating">Rating * (Select one)</label>
                    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 10px;">
                        <div style="display: flex; gap: 15px; flex-wrap: wrap; justify-content: center;">
                            <label style="display: flex; flex-direction: column; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; padding: 10px; border-radius: 8px; transition: all 0.3s ease;">
                                <input type="radio" name="rating" value="1" required style="cursor: pointer;">
                                <span style="font-size: 2.5rem; line-height: 1;">⭐</span>
                                <span style="font-size: 0.9rem; color: #666;">Poor</span>
                            </label>
                            <label style="display: flex; flex-direction: column; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; padding: 10px; border-radius: 8px; transition: all 0.3s ease;">
                                <input type="radio" name="rating" value="2" style="cursor: pointer;">
                                <span style="font-size: 2.5rem; line-height: 1;">⭐⭐</span>
                                <span style="font-size: 0.9rem; color: #666;">Fair</span>
                            </label>
                            <label style="display: flex; flex-direction: column; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; padding: 10px; border-radius: 8px; transition: all 0.3s ease;">
                                <input type="radio" name="rating" value="3" style="cursor: pointer;">
                                <span style="font-size: 2.5rem; line-height: 1;">⭐⭐⭐</span>
                                <span style="font-size: 0.9rem; color: #666;">Good</span>
                            </label>
                            <label style="display: flex; flex-direction: column; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; padding: 10px; border-radius: 8px; transition: all 0.3s ease;">
                                <input type="radio" name="rating" value="4" style="cursor: pointer;">
                                <span style="font-size: 2.5rem; line-height: 1;">⭐⭐⭐⭐</span>
                                <span style="font-size: 0.9rem; color: #666;">Very Good</span>
                            </label>
                            <label style="display: flex; flex-direction: column; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; padding: 10px; border-radius: 8px; transition: all 0.3s ease;">
                                <input type="radio" name="rating" value="5" style="cursor: pointer;">
                                <span style="font-size: 2.5rem; line-height: 1;">⭐⭐⭐⭐⭐</span>
                                <span style="font-size: 0.9rem; color: #ff4500; font-weight: bold;">Excellent</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="comment">Your Feedback/Comment *</label>
                    <textarea id="comment" name="comment" required placeholder="Please share your experience with us..." 
                              style="min-height: 150px;"><?php echo isset($_POST['comment']) ? htmlspecialchars($_POST['comment']) : ''; ?></textarea>
                </div>

                <button type="submit" class="btn btn-secondary" style="width: 100%;">Submit Feedback</button>
            </form>

            <p style="text-align: center; margin-top: 20px; color: #666;">
                Your feedback helps us serve you better. Thank you! 🙏
            </p>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
