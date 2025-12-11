# Keralan Kitchen - Quick Start Guide

## ⚡ 5-Minute Setup

### Step 1: Import Database Schema
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **New** database → Name it: `keralan_kitchen`
3. Open **SQL** tab
4. Copy all content from `db_setup.sql` file
5. Paste and click **Go**
✅ Database created with sample data!

### Step 2: Verify Files
Ensure these files are in `C:\xampp\htdocs\kitchen\`:
```
✓ config.php
✓ index.php
✓ login.php
✓ registration.php
✓ menu.php
✓ cart.php
✓ checkout.php
✓ payment.php
✓ orders.php
✓ feedback.php
✓ contactus.php
✓ admin.php
✓ css/style.css
✓ js/script.js
✓ images/
```

### Step 3: Start Application
1. Open browser
2. Go to: **`http://localhost/kitchen/`**
3. You should see the Keralan Kitchen homepage
✅ Application is running!

---

## 🔐 Default Credentials

### Admin Panel Access
- URL: `http://localhost/kitchen/admin.php`
- Password: `admin123` (⚠️ Change this in production!)

### Test User
- Email: `test@example.com`
- Password: `password123`

You can also register a new account on the Register page.

---

## 📋 Common Tasks

### Register a New User
1. Click **Register** on homepage
2. Fill in all required fields
3. Password must be minimum 6 characters
4. Click **Register**
5. You'll get a success message → Click **Login here**

### Login
1. Click **Login**
2. Enter email and password
3. Click **Login**
✅ You're now logged in!

### Browse Menu
1. Click **Menu** in navigation
2. View all food items
3. Search by item name in search box
4. Filter by category using dropdown
5. Click **Add to Cart** on items you want

### Place an Order
1. Add items to cart
2. Click **Cart** icon (shows item count)
3. Review items, adjust quantities
4. Click **Proceed to Checkout**
5. Fill delivery details
6. Select payment method
7. Click **Complete Order**

### View Orders
1. Click **My Orders**
2. See all your past orders
3. Click **View Details** to see order contents
4. Leave feedback if order was delivered

### Contact Admin
1. Click **Contact** 
2. Fill the contact form
3. Your message saves to database
4. Admin can view in **Admin Panel → Messages**

---

## 🛠️ Database Tables Overview

### users
Stores user registration data
```
id, fullname, email, password (hashed), address, city, gender, phone, created_at
```

### menu_items
All food items available
```
id, name, description, price, category, image_path, is_available, created_at
```

### orders
Customer orders
```
id, user_id, order_date, total_amount, status, delivery_address, contact_number, payment_mode, notes
```

### order_items
Individual items in each order
```
id, order_id, menu_item_id, quantity, unit_price, subtotal
```

### payments
Payment information
```
id, order_id, user_id, amount, payment_mode, transaction_id, payment_date, status
```

### contact_messages
Messages from contact form
```
id, name, email, phone, subject, message, status, created_at
```

### feedback
Customer reviews and ratings
```
id, user_id, order_id, rating, comment, created_at
```

### cart
Shopping cart items (user-specific)
```
id, user_id, menu_item_id, quantity, added_at
```

---

## 🖼️ Adding Images

### Method 1: Use Real Images
1. Place food images in `kitchen/images/` folder
2. Image names must match database:
   - appam.jpg
   - biryani.jpg
   - etc.
3. Supported formats: JPG, PNG, GIF

### Method 2: Use Placeholder Generator
If images don't exist, the app shows placeholders:
```
http://localhost/kitchen/placeholder.php?w=200&h=200&t=ItemName
```

### Update Database with Image Paths
In phpMyAdmin, for each menu item:
```sql
UPDATE menu_items SET image_path = 'images/itemname.jpg' WHERE id = 1;
```

---

## 🔍 Testing Checklist

Test these features to ensure everything works:

✅ **Registration**
- Create new account
- Password validation works
- Email uniqueness checked

✅ **Login/Logout**
- Login with valid credentials
- Logout clears session
- Login redirect works

✅ **Menu**
- All items display
- Search functionality works
- Filter by category works

✅ **Cart**
- Add items to cart
- Update quantities
- Remove items
- Cart persists after refresh

✅ **Checkout**
- Order created in database
- Total calculated correctly
- Delivery details saved

✅ **Orders**
- Orders visible in My Orders
- Order details show items
- Status updates work (admin)

✅ **Admin Panel**
- Login with admin123
- View orders list
- Update order status
- View users
- View feedback
- View messages

---

## 🚀 Performance Tips

### Optimize Images
```bash
# Use ImageMagick or online tools
# Reduce file size to < 100KB per image
mogrify -resize 400x300 -quality 85 images/*.jpg
```

### Database Optimization
Add indexes for faster queries:
```sql
CREATE INDEX idx_user_id ON orders(user_id);
CREATE INDEX idx_order_date ON orders(order_date);
CREATE INDEX idx_email ON users(email);
```

### Cache Menu Items
For high traffic, cache menu in session:
```php
if (!isset($_SESSION['menu_cache'])) {
    $_SESSION['menu_cache'] = execute_query("SELECT * FROM menu_items")->fetch_all();
}
```

---

## 🔒 Security Notes

### Current Security Features
✅ Password hashing (BCRYPT)  
✅ Input sanitization  
✅ Email validation  
✅ Session management  
✅ SQL injection prevention  

### Production Improvements Needed
⚠️ Change admin password from `admin123`  
⚠️ Enable HTTPS (SSL/TLS)  
⚠️ Add CSRF tokens  
⚠️ Rate limiting on login  
⚠️ Regular security audits  
⚠️ Update PHP/MySQL regularly  

---

## 🐛 Troubleshooting

### Problem: Database Connection Error
**Solution:**
1. Verify XAMPP MySQL is running
2. Check database name is `keralan_kitchen`
3. Verify `config.php` credentials

### Problem: Images Not Showing
**Solution:**
1. Check `images/` folder exists
2. Verify image file names match database
3. Check file permissions (755 for folder, 644 for files)

### Problem: Cart Not Working
**Solution:**
1. Ensure you're logged in
2. Check JavaScript is enabled
3. Check browser console for errors
4. Verify `cart_handler.php` is accessible

### Problem: Session Lost After Refresh
**Solution:**
1. Check cookies are enabled
2. Check `session_start()` in `config.php`
3. Verify PHP session folder has write permissions

### Problem: 404 Error on Login
**Solution:**
1. Ensure file is named `login.php` (not Login.php)
2. Check files are in correct folder
3. Verify URLs in forms are correct

---

## 📱 Mobile Optimization

The CSS includes responsive design for mobile devices:
- Grid layout adapts to screen size
- Tables are readable on mobile
- Forms are touch-friendly
- Navigation is mobile-optimized

Test on mobile:
```
http://localhost/kitchen/ (on same network)
```

---

## 💾 Backup & Recovery

### Backup Database
```bash
# Windows Command Prompt
mysqldump -u root keralan_kitchen > backup.sql
```

### Restore Database
```bash
# In phpMyAdmin SQL tab or:
mysql -u root keralan_kitchen < backup.sql
```

### Backup Files
Copy entire `kitchen/` folder to external storage regularly.

---

## 📞 Support

**For Issues:**
1. Check README.md for detailed documentation
2. Review error messages carefully
3. Check browser console (F12)
4. Check XAMPP error logs
5. Verify database connection

**Contact:**
- Email: info@keralankitchen.com
- Phone: +91-9876543210

---

## ✨ Features Summary

✅ Complete user authentication system  
✅ Restaurant menu management  
✅ Shopping cart with AJAX  
✅ Order processing system  
✅ Multiple payment options  
✅ Order tracking  
✅ Feedback & rating system  
✅ Contact management  
✅ Admin dashboard  
✅ Responsive design  
✅ Database integration  
✅ Security features  
✅ Sample data included  

---

**Ready to Launch!** 🍲

Visit: `http://localhost/kitchen/`

Enjoy! 🎉
