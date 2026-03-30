# TechStore Setup Guide

## System Requirements

- **PHP Version**: 7.4 or higher
- **Web Server**: Apache, Nginx, or PHP Built-in Server
- **Disk Space**: At least 100 MB
- **Browser**: Modern browser (Chrome, Firefox, Safari, Edge)
- **OS**: Windows, macOS, Linux

## Step-by-Step Installation

### Option 1: Using PHP Built-in Server (Easiest)

**Step 1**: Navigate to project directory
```bash
cd c:\Users\legio\OneDrive\Desktop\مشروع الوزاره
```

**Step 2**: Start PHP server
```bash
php -S localhost:8000
```

**Step 3**: Open in browser
```
http://localhost:8000
```

### Option 2: Using XAMPP (Windows)

**Step 1**: Install XAMPP from https://www.apachefriends.org

**Step 2**: Start XAMPP Control Panel and enable Apache and PHP

**Step 3**: Copy project to htdocs
```
C:\xampp\htdocs\مشروع الوزاره
```

**Step 4**: Access in browser
```
http://localhost/مشروع الوزاره
```

### Option 3: Using WAMP (Windows)

**Step 1**: Install WAMP from http://www.wampserver.com

**Step 2**: Start WAMP services

**Step 3**: Copy project to www folder
```
C:\wamp\www\مشروع الوزاره
```

**Step 4**: Access in browser
```
http://localhost/مشروع الوزاره
```

### Option 4: Using LAMP (Linux)

**Step 1**: Install Apache and PHP
```bash
sudo apt-get install apache2 php libapache2-mod-php
```

**Step 2**: Copy project to web root
```bash
sudo cp -r مشروع الوزاره /var/www/html/
sudo chown -R www-data:www-data /var/www/html/مشروع الوزاره
```

**Step 3**: Enable mod_rewrite (if needed)
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

**Step 4**: Access in browser
```
http://localhost/مشروع الوزاره
```

## Post-Installation Setup

### 1. Create Required Directories

Ensure these directories exist:
```
data/
public/uploads/
public/assets/images/
```

If not, create them:
```bash
mkdir -p data public/uploads public/assets/images
```

### 2. Set Directory Permissions

On Linux/macOS:
```bash
chmod 755 data
chmod 755 public/uploads
```

### 3. Add Product Images

Add images to `public/assets/images/`:
- headphones.jpg
- smartwatch.jpg
- laptop-stand.jpg
- usb-cable.jpg
- charger.jpg
- mouse.jpg
- keyboard.jpg
- screen-protector.jpg

**Note**: You can use placeholder images or download from:
- https://unsplash.com
- https://pexels.com
- https://pixabay.com

### 4. Verify PHP Configuration

Create a test file to verify PHP:
```php
<?php phpinfo(); ?>
```

Access it in browser to confirm PHP is working.

## Configuration

### Modifying Product Data

Edit `src/config/products.php` to change products:

```php
$products = [
    [
        'id' => 1,
        'name' => 'Product Name',
        'price' => 99.99,
        'image' => 'image.jpg',
        'category' => 'Category',
        'description' => 'Product description'
    ],
    // Add more products...
];
```

### Modifying Store Information

Update footer and contact information in:
- `src/includes/footer.php` - Company info and links
- `about.php` - About Us page content
- `contact.php` - Contact information

## Testing the Installation

### 1. Home Page Test
- [ ] Navigate to home page
- [ ] Check navbar displays correctly
- [ ] Verify hero section shows
- [ ] Confirm featured products load
- [ ] Check responsive design on mobile

### 2. Products Page Test
- [ ] All 8 products display
- [ ] Category filter works
- [ ] "Add to Cart" button works
- [ ] "View" button opens product details

### 3. Product Details Test
- [ ] Product information displays
- [ ] Image loads correctly
- [ ] Add to cart with quantity works
- [ ] Star rating shows

### 4. Cart Test
- [ ] Items add to cart
- [ ] Cart count updates in navbar
- [ ] Quantity can be edited
- [ ] Items can be removed
- [ ] Total calculates correctly
- [ ] Shipping cost updates for > $50

### 5. Checkout Test
- [ ] Form fields validate
- [ ] All information required
- [ ] Order summary shows correct total
- [ ] Order submits successfully

### 6. Confirmation Test
- [ ] Order number generates
- [ ] Customer info displays
- [ ] Total breakdown shows
- [ ] Links to continue shopping work

### 7. Info Pages Test
- [ ] About page loads
- [ ] Contact page loads
- [ ] Contact form works
- [ ] Footer displays on all pages

## Database Setup (Optional - JSON)

The project uses JSON files for data storage in the `data/` directory:

### Viewing Data Files
```bash
# View stored orders
cat data/orders.json

# View customer data
cat data/customers.json
```

### Manual Data Entry
You can edit JSON files manually, but ensure valid JSON format:
```json
{
    "orders": [
        {
            "id": 1,
            "customer": "John Doe",
            "total": 150.00,
            "date": "2024-01-01"
        }
    ]
}
```

## Customization

### Change Store Name
Search for "TechStore" in all files and replace with your store name:
```bash
# Linux/macOS
grep -r "TechStore" .

# Or use Find & Replace in your editor
```

### Change Colors
Edit `public/assets/css/style.css`:
```css
:root {
    --primary-color: #007bff;  /* Change this */
    --secondary-color: #343a40;
    /* ... */
}
```

### Change Bootstrap Theme
Replace Bootstrap CDN link in `src/includes/header.php`:
```html
<!-- Change this line -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
```

## Deployment

### Local Network Access
If running on localhost:8000, access from other devices:
```
http://YOUR_IP_ADDRESS:8000
```

### Deploy to Web Hosting

1. **Upload Files to Server**
   - Use FTP/SFTP to upload project
   - Maintain folder structure

2. **Configure PHP**
   - Verify PHP version on host
   - Enable required PHP extensions

3. **Database Setup** (if upgrading to MySQL)
   - Create database on host
   - Update connection strings

4. **Test on Live Server**
   - Verify all pages load
   - Test shopping cart
   - Check image paths

### Free Hosting Options

- **Netlify** (Static files only)
- **Vercel** (Static files only)
- **000webhost** (PHP hosting)
- **Infinityfree** (Free PHP hosting)
- **Heroku** (With buildpack)

## Troubleshooting

### PHP Not Working
- **Check**: PHP is installed and running
- **Solution**: `php -v` to verify installation
- **Check**: Extension enabled in php.ini
- **Solution**: Uncomment required extensions

### Images Not Showing
- **Check**: Images in correct folder
- **Check**: Image filenames match exactly
- **Solution**: Use absolute paths or verify relative paths
- **Solution**: Check file permissions (644)

### Sessions Not Persisting
- **Check**: `session.path` in php.ini
- **Check**: Folder permissions
- **Solution**: Create `/var/lib/php/sessions` if missing
- **Solution**: Set proper permissions: `chmod 1733`

### Cart Empty After Refresh
- **Check**: JavaScript is enabled
- **Check**: Browser cookies enabled
- **Solution**: Check browser console for errors
- **Solution**: Clear cache and cookies

### Blank Pages
- **Check**: PHP errors
- **Solution**: Enable error reporting in php.ini
- **Solution**: Check error_log for details
- **Solution**: Add to index of file:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Form Not Submitting
- **Check**: JavaScript console for errors
- **Check**: Form validation rules
- **Solution**: Test with invalid data first
- **Solution**: Disable client-side validation temporarily

## Performance Optimization

### Enable Caching
Add to `.htaccess`:
```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

### Compress Files
Add to `.htaccess`:
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript
</IfModule>
```

### Minify CSS and JavaScript
Use online minifiers or tools:
- https://minifier.org
- https://www.minifycode.com

## Security Considerations

### For Development Only
⚠️ **Warning**: This project is for educational use only

### Production Security (If Deploying)
- [ ] Use HTTPS (SSL certificate)
- [ ] Validate all user inputs
- [ ] Sanitize output
- [ ] Update PHP to latest version
- [ ] Keep dependencies updated
- [ ] Use parameterized queries (if using database)
- [ ] Implement user authentication
- [ ] Add CSRF tokens to forms
- [ ] Use prepared statements
- [ ] Store sensitive data securely

## Maintenance

### Regular Tasks
- [ ] Update PHP version
- [ ] Update Bootstrap version
- [ ] Backup database (if using)
- [ ] Monitor log files
- [ ] Review security updates

### Code Updates
When making changes:
1. Test locally first
2. Backup working version
3. Deploy changes
4. Verify all pages work
5. Test shopping cart flow

## Support Resources

- **PHP Documentation**: https://www.php.net/docs.php
- **Bootstrap Documentation**: https://getbootstrap.com/docs
- **JavaScript Reference**: https://developer.mozilla.org/docs
- **Font Awesome Icons**: https://fontawesome.com/icons

## Next Steps

1. ✅ Complete installation
2. ✅ Add product images
3. ✅ Test all functionality
4. ✅ Customize for your store
5. ✅ Create presentation
6. ✅ Deploy to hosting
7. ✅ Submit for grading

---

**Setup Complete!** Your TechStore is ready to use. 🎉
