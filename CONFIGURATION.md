<?php
/**
 * IMPORTANT: This is a reference file showing how to customize the application
 * DO NOT delete or rename config.php - use this file as a guide only
 */

// ============================================
// DATABASE CONFIGURATION
// ============================================
// To change database connection, edit config.php

// Default XAMPP Settings:
// define('DB_HOST', 'localhost');
// define('DB_USER', 'root');
// define('DB_PASSWORD', '');
// define('DB_NAME', 'keralan_kitchen');

// For Remote Server (Example):
// define('DB_HOST', '192.168.1.100');
// define('DB_USER', 'kitchen_user');
// define('DB_PASSWORD', 'secure_password_here');
// define('DB_NAME', 'keralan_kitchen');


// ============================================
// ADMIN SETTINGS
// ============================================
// To change admin password, edit admin.php

// Find this line in admin.php:
// $admin_password = 'admin123';
// Change to your secure password


// ============================================
// BUSINESS INFORMATION
// ============================================
// To update business info, edit these files:

// 1. Phone Number - edit contactus.php
//    Search for: "+91-9876543210"
//    Replace with your phone

// 2. Email Address - edit contactus.php
//    Search for: "info@keralankitchen.com"
//    Replace with your email

// 3. Business Address - edit contactus.php
//    Update the address section

// 4. Working Hours - edit contactus.php
//    Update the hours

// 5. Business Name - edit header sections
//    Search for "Keralan Kitchen"
//    Replace throughout if needed


// ============================================
// STYLING & COLORS
// ============================================
// All colors are defined in css/style.css

// Primary Color (Orange):
// Search: #ff4500
// Replace with your color code

// Secondary Color (Green):
// Search: #28a745
// Replace with your color code

// Example Color Codes:
// Red: #dc3545
// Blue: #007bff
// Purple: #6f42c1
// Teal: #20c997


// ============================================
// PAYMENT INTEGRATION
// ============================================
// Currently supports: COD, UPI, Online (Demo)

// To add Razorpay (Recommended for India):
// 1. Register at https://razorpay.com
// 2. Get API keys from dashboard
// 3. Add this code to payment.php:
/*
<?php
require_once 'vendor/autoload.php';

$razorpay = new Razorpay\Api\Api(
    'YOUR_KEY_ID',
    'YOUR_KEY_SECRET'
);

$payment = $razorpay->payment->fetch($transaction_id);
if ($payment->status == 'captured') {
    // Update database
}
?>
*/

// To add Stripe:
// 1. Register at https://stripe.com
// 2. Get publishable and secret keys
// 3. Use Stripe.js library in payment form


// ============================================
// EMAIL CONFIGURATION
// ============================================
// To send automatic emails (optional)

// Add to config.php:
/*
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your_email@gmail.com';
$mail->Password = 'your_app_password';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
$mail->setFrom('noreply@keralankitchen.com', 'Keralan Kitchen');
$mail->addAddress($user_email);
$mail->Subject = 'Order Confirmation';
$mail->Body = 'Your order has been confirmed!';
$mail->send();
?>
*/


// ============================================
// DATABASE BACKUP
// ============================================
// Regular backups recommended

// Backup via Command Line (Windows):
// mysqldump -u root keralan_kitchen > backup_2024.sql

// Backup via PHPMyAdmin:
// 1. Select database: keralan_kitchen
// 2. Click Export
// 3. Click Go
// 4. Save the SQL file


// ============================================
// SSL/HTTPS SETUP (Production)
// ============================================
// Required for accepting real payments

// In config.php, add:
/*
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}
*/

// Get free SSL certificate from:
// https://letsencrypt.org/


// ============================================
// PERFORMANCE OPTIMIZATION
// ============================================
// For high traffic sites

// 1. Enable Caching
// 2. Compress images
// 3. Minify CSS/JS
// 4. Add database indexes
// 5. Use CDN for static files


// ============================================
// LOGGING & DEBUGGING
// ============================================
// To enable error logging, add to config.php:

/*
<?php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/errors.log');

error_reporting(E_ALL);

// Log queries
function log_query($sql) {
    file_put_contents(__DIR__ . '/queries.log', $sql . "\n", FILE_APPEND);
}
?>
*/


// ============================================
// SAMPLE PHP CUSTOMIZATIONS
// ============================================

// Add custom validation function:
/*
<?php
function validate_phone($phone) {
    return preg_match('/^[0-9]{10}$/', preg_replace('/[^\d]/', '', $phone));
}
?>
*/

// Add custom email template:
/*
<?php
function get_order_email($order_id) {
    $order = get_order_info($order_id);
    return "
        <h2>Order Confirmation</h2>
        <p>Order #$order_id has been confirmed</p>
        <p>Total: " . format_price($order['total_amount']) . "</p>
    ";
}
?>
*/

// Add SMS notification (using Twilio):
/*
<?php
require_once "vendor/autoload.php";
use Twilio\Rest\Client;

$sid = 'YOUR_ACCOUNT_SID';
$token = 'YOUR_AUTH_TOKEN';
$client = new Client($sid, $token);

$message = $client->messages->create(
    $customer_phone,
    [
        'from' => '+1234567890',
        'body' => 'Your order is confirmed! Order ID: #' . $order_id
    ]
);
?>
*/


// ============================================
// SECURITY ENHANCEMENTS
// ============================================

// Add CSRF Protection:
/*
<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

// In form:
<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

// Validate:
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token validation failed');
}
*/

// Add Rate Limiting:
/*
<?php
function check_rate_limit($user_id, $action, $limit = 5, $window = 60) {
    $key = "$user_id:$action";
    // Implementation using Redis or file storage
}
?>
*/


// ============================================
// DEPLOYMENT CHECKLIST
// ============================================

// Before going to production:
// ✓ Change admin password
// ✓ Set up HTTPS/SSL
// ✓ Update business information
// ✓ Add payment gateway
// ✓ Enable error logging
// ✓ Disable debug mode
// ✓ Backup database
// ✓ Test all forms
// ✓ Optimize images
// ✓ Update contact info
// ✓ Add privacy policy
// ✓ Add terms & conditions
// ✓ Set up email notifications
// ✓ Configure database backups
// ✓ Set up monitoring


// ============================================
// USEFUL LINKS
// ============================================

// Documentation:
// https://www.php.net/manual/
// https://www.w3schools.com/php/
// https://dev.mysql.com/doc/

// Payment Gateways:
// Razorpay: https://razorpay.com
// Stripe: https://stripe.com
// PayPal: https://paypal.com

// Email Services:
// SendGrid: https://sendgrid.com
// Mailgun: https://mailgun.com
// AWS SES: https://aws.amazon.com/ses/

// Hosting:
// DigitalOcean: https://www.digitalocean.com
// Linode: https://www.linode.com
// AWS: https://aws.amazon.com
// Bluehost: https://www.bluehost.com


// ============================================
// SUPPORT & RESOURCES
// ============================================

// For questions or issues:
// 1. Read README.md thoroughly
// 2. Check QUICKSTART.md for quick help
// 3. Review error logs in browser console (F12)
// 4. Check XAMPP error logs
// 5. Contact developer: info@keralankitchen.com

?>
