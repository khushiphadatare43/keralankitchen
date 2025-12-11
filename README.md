# Keralan Kitchen - Online Food Delivery System

A fully functional PHP-based online food delivery application with MySQL database integration.

## Features

✅ User Registration & Authentication  
✅ Secure Login System with Password Hashing  
✅ Browse Menu & Search/Filter Items  
✅ Shopping Cart Management  
✅ Order Management System  
✅ Multiple Payment Options (COD, UPI, Online)  
✅ Order Tracking  
✅ Feedback & Rating System  
✅ Contact Management  
✅ Responsive Design  
✅ Session Management  
✅ Data Validation & Sanitization  

## Project Structure

```
kitchen/
├── config.php                 # Database configuration & helpers
├── index.php                  # Home page with featured items
├── menu.php                   # Full menu with search & filter
├── login.php                  # User login page
├── registration.php           # New user registration
├── logout.php                 # User logout
├── cart.php                   # Shopping cart
├── cart_handler.php           # AJAX cart operations
├── checkout.php               # Order checkout
├── payment.php                # Payment processing
├── orders.php                 # User orders list
├── order_details.php          # Individual order details
├── order_confirmation.php     # Order confirmation page
├── feedback.php               # Feedback & rating form
├── contactus.php              # Contact form & info
├── db_setup.sql               # Database schema
├── css/
│   └── style.css              # Main stylesheet
├── js/
│   └── script.js              # JavaScript functions
└── images/                    # Image directory
```

## Database Schema

### Tables:
1. **users** - User accounts with authentication
2. **menu_items** - Food items catalog
3. **orders** - Customer orders
4. **order_items** - Items in each order
5. **payments** - Payment records
6. **contact_messages** - Contact form submissions
7. **feedback** - Customer feedback & ratings
8. **cart** - Shopping cart items

## Installation & Setup

### Prerequisites
- XAMPP or similar PHP/MySQL server
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Step 1: Create Database

1. Open phpMyAdmin (usually http://localhost/phpmyadmin)
2. Create a new database named `keralan_kitchen`
3. Go to SQL tab
4. Copy and paste the contents of `db_setup.sql`
5. Execute the SQL to create all tables

### Step 2: Configure Project

1. Extract the kitchen folder to `C:\xampp\htdocs\` (on Windows) or `/var/www/html/` (on Linux)
2. The `config.php` is already configured for XAMPP defaults:
   - Host: localhost
   - User: root
   - Password: (empty)
   - Database: keralan_kitchen

### Step 3: Access Application

1. Open browser and navigate to: `http://localhost/kitchen/`
2. You should see the Keralan Kitchen homepage

## User Workflow

### 1. Registration
- New users click "Register"
- Enter full name, email, address, phone, gender
- Password must be minimum 6 characters
- System validates and creates account with hashed password

### 2. Login
- Enter email and password
- Session starts upon successful login
- Redirected to homepage

### 3. Browse Menu
- Click "Menu" to view all items
- Search by item name or description
- Filter by category (Breakfast, Main Course, etc.)
- Click "Add to Cart" to add items

### 4. Shopping Cart
- View cart by clicking cart icon
- Modify quantity or remove items
- Cart persists in database (user-specific)

### 5. Checkout
- Review order summary
- Enter/confirm delivery address
- Select payment method
- Submit order

### 6. Payment
- For COD: Order confirmed immediately
- For Online/UPI: Redirect to payment page
- Enter transaction ID after payment

### 7. Order Tracking
- View all orders in "My Orders"
- Click order to see details, items, and status
- Leave feedback once order is delivered

## Key Features Explained

### Authentication
- Passwords hashed using PHP's `password_hash()` with BCRYPT algorithm
- Secure password verification with `password_verify()`
- Session-based authentication
- User data stored securely in database

### Shopping Cart
- AJAX-based add/remove/update operations
- Cart data persistent in MySQL
- Real-time cart count updates
- User-specific cart items

### Order Management
- Orders linked to user accounts
- Each order contains multiple items
- Order status tracking (Pending, Confirmed, Delivered, Cancelled)
- Complete order history

### Security Features
- Input sanitization with `real_escape_string()`
- Email validation with `filter_var()`
- Phone number validation (10 digits)
- SQL injection prevention
- Data validation on both client and server

### Payment System
- Multiple payment modes (COD, UPI, Online)
- Payment tracking with transaction IDs
- Payment status management
- Order confirmation after payment

## Database Queries

### Get User Orders
```php
$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
```

### Get Cart Items
```php
$sql = "SELECT * FROM cart WHERE user_id = $user_id";
```

### Insert Order
```php
$sql = "INSERT INTO orders (user_id, total_amount, status, delivery_address, contact_number, payment_mode) VALUES (...)";
```

## Customization Guide

### Add New Menu Items
Edit `db_setup.sql` or use phpMyAdmin:
```sql
INSERT INTO menu_items (name, description, price, category, image_path) 
VALUES ('Item Name', 'Description', 299.99, 'Category', 'images/item.jpg');
```

### Change Colors
Edit `css/style.css`:
- Primary Color: `#ff4500` (Orange)
- Secondary Color: `#28a745` (Green)
- Background: `#f5f5f5` (Light Gray)

### Modify Contact Info
Edit `contactus.php` to update:
- Phone number
- Email address
- Business address
- Working hours

## Testing Accounts

After setup, test the system:

### Sample User (from db_setup.sql)
- Email: Can register new account
- Password: Any password (min 6 chars)

### Sample Menu Items
The database comes pre-populated with 12 sample Kerala food items including:
- Appam (₹80)
- Biryani (₹250)
- Fish Curry (₹220)
- And more...

## Payment Gateway Integration (Future)

To integrate real payment gateways:

1. **Razorpay** (Recommended for India)
   - Register at https://razorpay.com
   - Get API keys
   - Use Razorpay SDK in `payment.php`

2. **PayPal**
   - Register at https://paypal.com
   - Use PayPal SDK for integration

3. **Stripe**
   - Register at https://stripe.com
   - Implement Stripe payment flow

## Troubleshooting

### Database Connection Error
- Check XAMPP MySQL is running
- Verify database name in `config.php`
- Ensure `keralan_kitchen` database exists

### Images Not Loading
- Check `images/` directory exists
- Verify image paths in database
- Ensure images have correct file names

### Session Issues
- Check cookies are enabled in browser
- Verify `session_start()` is called in `config.php`
- Clear browser cache if needed

### Cart Not Working
- Ensure you're logged in
- Check JavaScript is enabled
- Verify `cart_handler.php` is accessible
- Check browser console for errors

## Performance Tips

1. **Add Indexes** to frequently queried fields
2. **Cache** menu items if list is large
3. **Optimize** images for web (use tools like TinyPNG)
4. **Use** prepared statements for complex queries

## Security Checklist

✅ Password hashing implemented  
✅ Input sanitization in place  
✅ Session management enabled  
✅ Email validation  
✅ Phone number validation  
✅ User authentication required for orders  
✅ HTTPS recommended for production  
⬜ Add CSRF tokens (future enhancement)  
⬜ Add rate limiting (future enhancement)  

## File Descriptions

| File | Purpose |
|------|---------|
| `config.php` | Database connection & helper functions |
| `index.php` | Home page with featured items |
| `menu.php` | Full menu display & search |
| `login.php` | User authentication |
| `registration.php` | New user account creation |
| `cart.php` | Shopping cart display |
| `checkout.php` | Order submission form |
| `payment.php` | Payment processing |
| `orders.php` | User order history |
| `feedback.php` | Customer feedback form |
| `contactus.php` | Contact form & business info |
| `css/style.css` | All styling |
| `js/script.js` | Client-side functionality |
| `db_setup.sql` | Database schema |

## Support & Maintenance

- Regularly backup database
- Update PHP to latest version
- Monitor order volumes
- Maintain menu items
- Keep inventory updated
- Regular security audits

## License

This project is created for Keralan Kitchen. All rights reserved.

## Contact

For support or questions:
- Email: info@keralankitchen.com
- Phone: +91-9876543210
- Hours: 10 AM - 11 PM (Monday-Sunday)

---

**Version:** 1.0  
**Last Updated:** December 2025  
**PHP Version:** 7.4+  
**MySQL Version:** 5.7+
