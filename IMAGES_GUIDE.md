# 🖼️ Keralan Kitchen - How to Add Images

## Image Selection System

The admin panel now has an easy image selector dropdown for menu items!

### Available Image Paths (Pre-configured)

When adding or editing menu items, you can select from these pre-configured image paths:

```
🥞 Appam                  → images/appam.jpg
🍲 Puttu & Kadala         → images/puttu.jpg
🥘 Dosa                   → images/dosa.jpg
⚪ Idli                    → images/idli.jpg
🍚 Biryani                → images/biryani.jpg
🍗 Chicken Curry          → images/chicken_curry.jpg
🐟 Fish Curry             → images/fish_curry.jpg
🥘 Veg Stew               → images/veg_stew.jpg
📐 Samosa                 → images/samosa.jpg
🍟 Pakora                 → images/pakora.jpg
🥤 Mango Lassi            → images/mango_lassi.jpg
🍪 Gulab Jamun            → images/gulab_jamun.jpg
```

## Steps to Add Images

### Step 1: Prepare Your Images
1. Get food images (JPG, PNG format recommended)
2. Rename them according to the paths above
3. For example: `appam.jpg`, `biryani.jpg`, etc.

### Step 2: Upload Images to Server
1. Using FTP or file manager, navigate to: `c:\xampp\htdocs\kitchen\images\`
2. Upload your renamed image files to this folder
3. Ensure folder permissions allow read access

### Step 3: Use Image Selector in Admin Panel
1. Go to Admin Panel → Menu Management
2. When adding/editing menu items:
   - **Option A**: Select from dropdown (easy!) 
   - **Option B**: Type custom path in text field below (for custom images)

### Step 4: Verify Images Display
1. Go to Homepage or Menu page
2. Check if images display correctly
3. If not displaying, verify:
   - File names match exactly
   - Files are in `images/` folder
   - File permissions allow reading

---

## Custom Image Paths

If you want to use different image paths, simply:
1. Upload your images to `images/` folder
2. Click "Or Enter Custom Path" option
3. Type the full path: `images/your_image_name.jpg`

---

## File Format & Size Recommendations

| Property | Recommendation |
|----------|-----------------|
| Format | JPG or PNG |
| Size | 500x400 pixels or larger |
| File Size | Less than 2MB |
| Aspect Ratio | Any (will be contained in 200px height) |

---

## Troubleshooting Images

### Images Not Showing?

**Problem**: Images showing as broken placeholders

**Solutions**:
1. Check if image file exists in `images/` folder
2. Verify image path is exactly correct (case-sensitive)
3. Ensure image file format is supported (JPG, PNG)
4. Check folder permissions (should be readable)
5. Clear browser cache and refresh

### Image Path Examples

❌ **Wrong**:
- `appam.jpg` (missing images/ folder)
- `Images/appam.jpg` (wrong case)
- `image/appam.jpg` (wrong folder name)

✅ **Correct**:
- `images/appam.jpg`
- `images/biryani.jpg`
- `images/custom_item.jpg`

---

## Quick Reference

### Add Menu Item with Image
1. Admin Panel → Menu Management
2. Fill item details
3. Select image from dropdown OR type custom path
4. Click "Add Menu Item"

### Edit Menu Item Image
1. Admin Panel → Menu Management
2. Click "Edit" on item
3. Change image selection
4. Click "Update Menu Item"

### Clear All Data
1. Admin Panel → Database
2. Click "Clear All Data" (deletes users/orders but keeps menu items)
3. Click "Reset Menu Items" (restores original 12 items)

---

## Example: Adding Custom Food Image

1. You have a food photo: `my_special_dish.jpg`
2. Upload to: `c:\xampp\htdocs\kitchen\images\my_special_dish.jpg`
3. In Admin Panel → Add New Menu Item:
   - Name: "Special Dish"
   - Custom Image Path: `images/my_special_dish.jpg`
   - Fill other details...
   - Click "Add Menu Item"

✅ Your custom image will now display!

---

**Need help?** Check the main README.md file or ensure all steps are completed correctly.
