<?php
/**
 * Keralan Kitchen - Project Directory Index
 * This file helps navigate the complete project
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Directory - Keralan Kitchen</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        header {
            background: #ff4500;
            color: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        h1 {
            margin: 0 0 10px 0;
            font-size: 2.5rem;
        }
        .subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #ff4500;
        }
        .card h3 {
            color: #ff4500;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        .card ul {
            list-style: none;
            padding-left: 0;
        }
        .card li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .card li:last-child {
            border-bottom: none;
        }
        .card a {
            color: #ff4500;
            text-decoration: none;
            font-weight: bold;
        }
        .card a:hover {
            text-decoration: underline;
        }
        .section-title {
            font-size: 1.5rem;
            color: #ff4500;
            margin: 30px 0 15px 0;
            border-bottom: 2px solid #ff4500;
            padding-bottom: 10px;
        }
        .documentation {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .doc-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .doc-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .doc-title {
            color: #ff4500;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .doc-desc {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        .file-path {
            background: #f9f9f9;
            padding: 5px 10px;
            border-radius: 3px;
            font-family: monospace;
            font-size: 0.85rem;
            color: #555;
        }
        .status {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.8rem;
            margin-left: 10px;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #ff4500;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background: #e63e00;
        }
        .btn-secondary {
            background: #28a745;
        }
        .btn-secondary:hover {
            background: #218838;
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            border-radius: 10px;
        }
        .quick-links {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .quick-links a {
            display: inline-block;
            margin-right: 15px;
            margin-bottom: 10px;
            padding: 8px 12px;
            background: #2196f3;
            color: white;
            text-decoration: none;
            border-radius: 3px;
        }
        .quick-links a:hover {
            background: #1976d2;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🍲 Keralan Kitchen</h1>
            <p class="subtitle">Online Food Delivery System - Project Directory</p>
        </header>

        <div class="quick-links">
            <strong>⚡ Quick Access:</strong>
            <a href="index.php">Go to App</a>
            <a href="admin.php">Admin Panel</a>
            <a href="menu.php">Menu</a>
            <a href="login.php">Login</a>
            <a href="registration.php">Register</a>
        </div>

        <h2 class="section-title">📱 Live Application</h2>
        <div class="grid">
            <div class="card">
                <h3>🏠 User Application</h3>
                <ul>
                    <li><a href="index.php">Homepage</a></li>
                    <li><a href="menu.php">Browse Menu</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="registration.php">Register</a></li>
                    <li><a href="cart.php">Shopping Cart</a></li>
                    <li><a href="feedback.php">Feedback</a></li>
                    <li><a href="contactus.php">Contact Us</a></li>
                </ul>
            </div>

            <div class="card">
                <h3>👨‍💼 Admin Panel</h3>
                <ul>
                    <li><a href="admin.php">Dashboard</a></li>
                    <li>Orders Management</li>
                    <li>User Management</li>
                    <li>Feedback Review</li>
                    <li>Message Management</li>
                </ul>
                <p style="margin-top: 15px; color: #666; font-size: 0.9rem;">
                    <strong>Note:</strong> Password: <code>admin123</code><br>
                    ⚠️ Change this before production!
                </p>
            </div>
        </div>

        <h2 class="section-title">📚 Documentation</h2>
        <div class="documentation">
            <div class="doc-item">
                <div class="doc-title">📖 README.md <span class="status">Start Here</span></div>
                <div class="doc-desc">
                    Complete technical documentation with features, database schema, installation guide, and troubleshooting.
                </div>
                <div class="file-path">kitchen/README.md</div>
            </div>

            <div class="doc-item">
                <div class="doc-title">⚡ QUICKSTART.md <span class="status">5 Min Setup</span></div>
                <div class="doc-desc">
                    Quick 5-minute setup guide with database import, testing, and common tasks.
                </div>
                <div class="file-path">kitchen/QUICKSTART.md</div>
            </div>

            <div class="doc-item">
                <div class="doc-title">🔧 CONFIGURATION.md</div>
                <div class="doc-desc">
                    Customization reference guide. How to change colors, integrate payment gateways, add email notifications, etc.
                </div>
                <div class="file-path">kitchen/CONFIGURATION.md</div>
            </div>

            <div class="doc-item">
                <div class="doc-title">📋 PROJECT_SUMMARY.md</div>
                <div class="doc-desc">
                    Complete project overview with features checklist, file statistics, and implementation details.
                </div>
                <div class="file-path">kitchen/PROJECT_SUMMARY.md</div>
            </div>

            <div class="doc-item">
                <div class="doc-title">✅ INSTALLATION_VERIFICATION.md</div>
                <div class="doc-desc">
                    Step-by-step verification checklist to confirm everything is installed and working correctly.
                </div>
                <div class="file-path">kitchen/INSTALLATION_VERIFICATION.md</div>
            </div>
        </div>

        <h2 class="section-title">📁 Project Files Structure</h2>
        <div class="grid">
            <div class="card">
                <h3>🐘 PHP Files (16)</h3>
                <ul>
                    <li>config.php - Database config</li>
                    <li>index.php - Homepage</li>
                    <li>login.php - User login</li>
                    <li>registration.php - New user</li>
                    <li>menu.php - Menu display</li>
                    <li>cart.php - Shopping cart</li>
                    <li>checkout.php - Checkout form</li>
                    <li>payment.php - Payment page</li>
                    <li>orders.php - Order history</li>
                    <li>order_details.php - Order details</li>
                    <li>order_confirmation.php - Confirmation</li>
                    <li>feedback.php - Feedback form</li>
                    <li>contactus.php - Contact form</li>
                    <li>admin.php - Admin panel</li>
                    <li>cart_handler.php - AJAX handler</li>
                    <li>placeholder.php - Image generator</li>
                </ul>
            </div>

            <div class="card">
                <h3>🎨 Assets</h3>
                <ul>
                    <li><strong>css/style.css</strong> - Main stylesheet</li>
                    <li><strong>js/script.js</strong> - JavaScript functions</li>
                    <li><strong>images/</strong> - Food images directory</li>
                </ul>
            </div>

            <div class="card">
                <h3>💾 Database</h3>
                <ul>
                    <li><strong>db_setup.sql</strong> - Database schema with:
                        <ul style="margin-top: 10px; padding-left: 20px;">
                            <li>8 tables</li>
                            <li>12 sample menu items</li>
                            <li>Complete relationships</li>
                            <li>Indexes included</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>

        <h2 class="section-title">📊 Database Tables (8)</h2>
        <div class="documentation">
            <div class="doc-item">
                <div class="doc-title">users</div>
                <div class="doc-desc">User accounts, registration data, authentication credentials</div>
            </div>
            <div class="doc-item">
                <div class="doc-title">menu_items</div>
                <div class="doc-desc">Food items catalog with prices, descriptions, images</div>
            </div>
            <div class="doc-item">
                <div class="doc-title">orders</div>
                <div class="doc-desc">Customer orders with status, total, delivery info</div>
            </div>
            <div class="doc-item">
                <div class="doc-title">order_items</div>
                <div class="doc-desc">Individual items in each order with quantities</div>
            </div>
            <div class="doc-item">
                <div class="doc-title">payments</div>
                <div class="doc-desc">Payment records with transaction IDs and status</div>
            </div>
            <div class="doc-item">
                <div class="doc-title">contact_messages</div>
                <div class="doc-desc">Contact form submissions from visitors</div>
            </div>
            <div class="doc-item">
                <div class="doc-title">feedback</div>
                <div class="doc-desc">Customer ratings and reviews with comments</div>
            </div>
            <div class="doc-item">
                <div class="doc-title">cart</div>
                <div class="doc-desc">Shopping cart items (user-specific, persistent)</div>
            </div>
        </div>

        <h2 class="section-title">🚀 Getting Started</h2>
        <div class="documentation">
            <div class="doc-item">
                <div class="doc-title">Step 1: Database Setup</div>
                <div class="doc-desc">
                    1. Open phpMyAdmin → Create database 'keralan_kitchen'<br>
                    2. Import db_setup.sql file<br>
                    3. Verify 8 tables created
                </div>
            </div>
            <div class="doc-item">
                <div class="doc-title">Step 2: Start Application</div>
                <div class="doc-desc">
                    1. Visit http://localhost/kitchen/<br>
                    2. Homepage should load successfully<br>
                    3. No error messages
                </div>
            </div>
            <div class="doc-item">
                <div class="doc-title">Step 3: Test Features</div>
                <div class="doc-desc">
                    1. Register new account<br>
                    2. Login with credentials<br>
                    3. Browse menu and add items<br>
                    4. Complete order checkout
                </div>
            </div>
            <div class="doc-item">
                <div class="doc-title">Step 4: Customize</div>
                <div class="doc-desc">
                    1. Update business information<br>
                    2. Add food images<br>
                    3. Change admin password<br>
                    4. Customize colors and styling
                </div>
            </div>
        </div>

        <h2 class="section-title">✨ Key Features</h2>
        <div class="grid">
            <div class="card">
                <h3>👥 User Management</h3>
                <ul>
                    <li>✅ Secure registration</li>
                    <li>✅ Password hashing</li>
                    <li>✅ Session login</li>
                    <li>✅ Profile management</li>
                </ul>
            </div>

            <div class="card">
                <h3>🍽️ Menu System</h3>
                <ul>
                    <li>✅ Browse items</li>
                    <li>✅ Search functionality</li>
                    <li>✅ Category filtering</li>
                    <li>✅ Price display</li>
                </ul>
            </div>

            <div class="card">
                <h3>🛒 Shopping Cart</h3>
                <ul>
                    <li>✅ Add/remove items</li>
                    <li>✅ Update quantities</li>
                    <li>✅ Persistent storage</li>
                    <li>✅ Real-time updates</li>
                </ul>
            </div>

            <div class="card">
                <h3>📦 Order Management</h3>
                <ul>
                    <li>✅ Checkout process</li>
                    <li>✅ Order tracking</li>
                    <li>✅ Status updates</li>
                    <li>✅ Order history</li>
                </ul>
            </div>

            <div class="card">
                <h3>💳 Payment System</h3>
                <ul>
                    <li>✅ COD support</li>
                    <li>✅ UPI payment</li>
                    <li>✅ Online payment</li>
                    <li>✅ Transaction tracking</li>
                </ul>
            </div>

            <div class="card">
                <h3>⭐ Reviews & Feedback</h3>
                <ul>
                    <li>✅ 5-star rating</li>
                    <li>✅ Customer reviews</li>
                    <li>✅ Contact form</li>
                    <li>✅ Message storage</li>
                </ul>
            </div>
        </div>

        <h2 class="section-title">🔐 Security Features</h2>
        <div class="documentation">
            <div class="doc-item">
                <div class="doc-title">✅ Authentication & Password</div>
                <div class="doc-desc">
                    BCRYPT password hashing, secure login, session management, password verification
                </div>
            </div>
            <div class="doc-item">
                <div class="doc-title">✅ Input Validation</div>
                <div class="doc-desc">
                    Email validation, phone number validation, form field validation, SQL injection prevention
                </div>
            </div>
            <div class="doc-item">
                <div class="doc-title">✅ Data Protection</div>
                <div class="doc-desc">
                    Input sanitization, XSS prevention, prepared query structure, user authentication checks
                </div>
            </div>
        </div>

        <h2 class="section-title">🎯 Quick Reference</h2>
        <div class="grid">
            <div class="card">
                <h3>🔗 Important URLs</h3>
                <ul>
                    <li><a href="http://localhost/kitchen/" target="_blank">App Homepage</a></li>
                    <li><a href="http://localhost/kitchen/admin.php" target="_blank">Admin Panel</a></li>
                    <li><a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a></li>
                </ul>
            </div>

            <div class="card">
                <h3>🔑 Default Credentials</h3>
                <ul>
                    <li><strong>Admin Password:</strong> admin123</li>
                    <li><strong>DB Host:</strong> localhost</li>
                    <li><strong>DB User:</strong> root</li>
                    <li><strong>DB Name:</strong> keralan_kitchen</li>
                </ul>
            </div>

            <div class="card">
                <h3>📞 Contact Information</h3>
                <ul>
                    <li><strong>Phone:</strong> +91-9876543210</li>
                    <li><strong>Email:</strong> info@keralankitchen.com</li>
                    <li><strong>Hours:</strong> 10 AM - 11 PM</li>
                </ul>
            </div>
        </div>

        <h2 class="section-title">📋 Final Checklist</h2>
        <div class="documentation">
            <div class="doc-item">
                <div class="doc-title">Before Going Live</div>
                <div class="doc-desc">
                    ✅ Database imported<br>
                    ✅ All features tested<br>
                    ✅ Admin password changed<br>
                    ✅ Business info updated<br>
                    ✅ Food images added<br>
                    ✅ Payment gateway ready<br>
                    ✅ Email notifications configured<br>
                    ✅ HTTPS enabled
                </div>
            </div>
        </div>

        <div class="button-group">
            <a href="index.php" class="btn">🏠 Go to Application</a>
            <a href="admin.php" class="btn btn-secondary">👨‍💼 Admin Panel</a>
            <a href="README.md" class="btn btn-danger">📖 Read Docs</a>
        </div>

        <footer>
            <p><strong>Keralan Kitchen</strong> - Online Food Delivery System</p>
            <p>✅ Version 1.0 | PHP 7.4+ | MySQL 5.7+ | Complete & Ready for Use</p>
            <p style="margin-top: 15px; opacity: 0.8;">
                For support, refer to README.md, QUICKSTART.md, or CONFIGURATION.md
            </p>
        </footer>
    </div>
</body>
</html>
