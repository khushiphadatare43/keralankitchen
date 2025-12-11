<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    // Validate input
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Name, email, and message are required!";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else if (!empty($phone) && !preg_match('/^[0-9]{10}$/', preg_replace('/[^\d]/', '', $phone))) {
        $error = "Phone number must be 10 digits!";
    } else {
        // Insert contact message
        $sql = "INSERT INTO contact_messages (name, email, phone, subject, message) 
                VALUES ('$name', '$email', '$phone', '$subject', '$message')";
        
        if (execute_query($sql)) {
            $success = "Thank you! Your message has been sent successfully. We'll get back to you soon!";
        } else {
            $error = "Error sending message. Please try again!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Keralan Kitchen</title>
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
        <h2 style="text-align: center; color: #ff4500; margin-bottom: 40px;">Contact Us</h2>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
            <!-- Contact Form -->
            <div class="form-container" style="max-width: none;">
                <h3 style="margin-top: 0;">Send us a Message</h3>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="POST" action="contactus.php">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required placeholder="Enter your full name" 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" placeholder="Enter your phone number (10 digits)" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="Enter subject" 
                               value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" required placeholder="Enter your message..." 
                                  style="min-height: 150px;"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-secondary" style="width: 100%;">Send Message</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #ff4500; margin-top: 0;">Get in Touch</h3>

                <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee;">
                    <h4 style="margin-top: 0; color: #ff4500;">📞 Phone</h4>
                    <p style="margin: 0;">
                        <a href="tel:+919876543210" style="color: #ff4500; text-decoration: none;">+91-9876-543-210</a><br>
                        <span style="color: #666; font-size: 0.9rem;">Available 24/7</span>
                    </p>
                </div>

                <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee;">
                    <h4 style="margin-top: 0; color: #ff4500;">📧 Email</h4>
                    <p style="margin: 0;">
                        <a href="mailto:info@keralankitchen.com" style="color: #ff4500; text-decoration: none;">info@keralankitchen.com</a><br>
                        <span style="color: #666; font-size: 0.9rem;">Response within 24 hours</span>
                    </p>
                </div>

                <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee;">
                    <h4 style="margin-top: 0; color: #ff4500;">📍 Address</h4>
                    <p style="margin: 0; color: #666;">
                        Keralan Kitchen<br>
                        123 Food Street<br>
                        Kochi, Kerala 682001<br>
                        India
                    </p>
                </div>

                <div>
                    <h4 style="margin-top: 0; color: #ff4500;">🕒 Working Hours</h4>
                    <p style="margin: 0; color: #666;">
                        Monday - Sunday<br>
                        10:00 AM - 11:00 PM<br>
                        <span style="font-size: 0.9rem;">Closed on major holidays</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>Email: info@keralankitchen.com | Phone: +91-9876543210</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
