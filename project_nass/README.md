# TechStore - E-Commerce Website Project

## Project Overview

**TechStore** is a fully functional, responsive e-commerce website built with **HTML, CSS, JavaScript, and PHP**. It simulates a complete online store for tech products and accessories with all essential e-commerce features.

## Project Description

This project demonstrates a complete full-stack web development implementation including:
- **Frontend**: Responsive design with Bootstrap 5
- **Backend**: PHP for dynamic content and session management
- **Database Simulation**: JSON-based data storage (no external database required)
- **Features**: Product catalog, shopping cart, checkout, user management, and more

## Technology Stack

- **Frontend**:
  - HTML5
  - CSS3 (Custom styling + Bootstrap 5)
  - JavaScript (Vanilla JS)
  - Bootstrap 5 Framework
  - Font Awesome Icons

- **Backend**:
  - PHP 7.4+
  - Session Management
  - File-based data storage (JSON)

- **Tools**:
  - Bootstrap CDN
  - Font Awesome CDN

## Features

### ✅ Core Features (Minimum Requirements Met)
1. **Home Page**
   - Responsive navbar with logo and navigation links
   - Hero section with call-to-action
   - Featured products showcase
   - Features/benefits section
   - Footer with company info

2. **Products Page**
   - Grid layout (responsive: 2 columns mobile, 4 columns desktop)
   - Product cards with image, name, price
   - "Add to Cart" button
   - Category filtering
   - Product information display

3. **Product Details Page**
   - Full product information
   - High-quality image display
   - Star rating system
   - Customer reviews section
   - Add to cart with quantity selector
   - Add to wishlist button

4. **Shopping Cart**
   - Display all cart items with images
   - Edit quantities
   - Remove items functionality
   - Dynamic total calculation
   - Order summary sidebar
   - Shipping cost calculation (free over $50)
   - Tax calculation (10%)

5. **Checkout Page**
   - Customer form (name, email, phone, address)
   - Shipping information collection
   - Payment method selection (demo only)
   - Order summary
   - Validation on form submission

6. **Order Confirmation Page**
   - Order number generation
   - Customer information display
   - Order total breakdown
   - Confirmation message

7. **About Us Page**
   - Company story and mission
   - Why choose us section
   - Team information
   - Contact details
   - Newsletter signup

8. **Contact Us Page**
   - Contact form (name, email, subject, message)
   - Contact information
   - Social media links
   - Business hours

### ✨ Advanced Features
- Toast notifications for user actions
- Smooth animations and transitions
- Lazy loading for images
- Form validation (email, phone)
- Mobile menu toggle
- Scroll-to-top button
- Coupon code system (backend ready)
- Cart count badge in navbar
- Responsive design for all screen sizes

## Folder Structure

```
مشروع الوزاره/
│
├── index.php                 # Home page
├── products.php              # Products listing page
├── product.php               # Product details page
├── cart.php                  # Shopping cart page
├── checkout.php              # Checkout page
├── order-confirmation.php    # Order confirmation page
├── about.php                 # About Us page
├── contact.php               # Contact Us page
│
├── data/                     # Data storage (JSON files)
│   ├── orders.json          # Stored orders
│   └── customers.json       # Customer information
│
├── public/                   # Public assets
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css    # Main stylesheet
│   │   ├── images/          # Product images
│   │   │   ├── headphones.jpg
│   │   │   ├── smartwatch.jpg
│   │   │   ├── laptop-stand.jpg
│   │   │   ├── usb-cable.jpg
│   │   │   ├── charger.jpg
│   │   │   ├── mouse.jpg
│   │   │   ├── keyboard.jpg
│   │   │   └── screen-protector.jpg
│   │   └── js/
│   │       └── app.js       # Main JavaScript file
│   └── uploads/             # User uploads (for future use)
│
└── src/                      # Source files
    ├── config/
    │   ├── database.php      # Database configuration & JSON handling
    │   └── products.php      # Product data configuration
    ├── classes/              # PHP classes (for future use)
    └── includes/
        ├── header.php        # Common header/navbar
        └── footer.php        # Common footer
```

## Main Files Explanation

### PHP Files

#### index.php
- Home page entry point
- Displays featured products
- Includes navbar and hero section

#### products.php
- Lists all products in a grid
- Implements category filtering
- Shows product information (name, price, category)

#### product.php
- Shows detailed product information
- Displays product image, description, reviews
- Allows quantity selection and adding to cart

#### cart.php
- Manages shopping cart operations
- Add items, update quantities, remove items
- Calculates totals, tax, and shipping
- Uses PHP sessions to store cart data

#### checkout.php
- Checkout form for customer information
- Collects shipping and billing information
- Displays order summary
- Validates form before submission

#### order-confirmation.php
- Displays order confirmation details
- Shows order number, customer info, and total
- Provides links to continue shopping

#### about.php & contact.php
- Static informational pages
- Contact form submission handling
- Business information display

### Configuration Files

#### src/config/database.php
- Handles JSON file read/write operations
- Initializes data directory
- Provides database utility functions

#### src/config/products.php
- Contains product data (8 sample products)
- Each product has: id, name, price, image, category, description

### Include Files

#### src/includes/header.php
- Common navbar for all pages
- Contains navigation menu
- Shows cart item count
- Uses Bootstrap navbar

#### src/includes/footer.php
- Common footer for all pages
- Contains company information
- Quick links section
- Social media links

### Frontend Files

#### public/assets/css/style.css
- Custom CSS styling
- Responsive design rules
- Animations and transitions
- Bootstrap customizations

#### public/assets/js/app.js
- Add to cart functionality
- Toast notifications
- Form validation
- Mobile menu toggle
- Cart utilities
- Search and filter functions

## How to Run the Project

### Prerequisites
- PHP 7.4 or higher installed
- Local development server (Apache, Nginx, or PHP built-in server)
- Web browser (Chrome, Firefox, Safari, Edge)

### Setup Steps

1. **Download/Clone the Project**
   ```bash
   # If using git
   git clone https://github.com/yourusername/techstore.git
   cd مشروع الوزاره
   ```

2. **Create Required Directories**
   ```bash
   mkdir -p data public/uploads public/assets/images
   ```

3. **Add Product Images**
   - Place product images in `public/assets/images/`
   - Required images (or use placeholders):
     - headphones.jpg
     - smartwatch.jpg
     - laptop-stand.jpg
     - usb-cable.jpg
     - charger.jpg
     - mouse.jpg
     - keyboard.jpg
     - screen-protector.jpg

4. **Start PHP Server**
   ```bash
   # Using PHP built-in server
   php -S localhost:8000
   ```

   **OR**

   - Use XAMPP, WAMP, or LAMP
   - Place project in htdocs (XAMPP) or www (WAMP)
   - Access via `http://localhost/مشروع الوزاره`

5. **Access the Application**
   - Open browser and navigate to:
     ```
     http://localhost:8000
     ```

## Usage Guide

### For Customers

1. **Browse Products**
   - Visit home page or products page
   - Use category filter to find products
   - Click "View" to see product details

2. **Add to Cart**
   - Click "Add to Cart" or "Add" button
   - Select quantity on product details page
   - View cart count in navbar

3. **Manage Cart**
   - Go to cart page to view items
   - Edit quantities or remove items
   - See real-time total calculation

4. **Checkout**
   - Click "Proceed to Checkout"
   - Fill in shipping information
   - Select payment method (demo only)
   - Submit order

5. **Order Confirmation**
   - View order number and details
   - Receive confirmation (in real app, would receive email)

### For Developers

1. **Adding New Products**
   - Edit `src/config/products.php`
   - Add new product array to `$products` array

2. **Modifying Styles**
   - Edit `public/assets/css/style.css`
   - Use Bootstrap classes for quick changes

3. **Adding Features**
   - Create new PHP files or pages
   - Add utility functions to `public/assets/js/app.js`
   - Use session management for user data

## Data Flow

### Cart Management
```
User clicks "Add to Cart"
    ↓
JavaScript captures product ID and quantity
    ↓
PHP cart.php processes action
    ↓
Item added to $_SESSION['cart']
    ↓
Cart count updated in navbar
    ↓
User redirected to cart page
```

### Checkout Process
```
User fills checkout form
    ↓
JavaScript validates form (email, phone)
    ↓
Form submitted to PHP
    ↓
PHP validates all fields
    ↓
Order stored in $_SESSION['order']
    ↓
Cart cleared ($_SESSION['cart'] = [])
    ↓
User redirected to confirmation page
```

## Responsive Design Breakpoints

- **Desktop**: 992px and up (4 products per row)
- **Tablet**: 768px to 991px (3-4 products per row)
- **Mobile**: Below 768px (2 products per row)
- **Small Mobile**: Below 576px (1-2 products per row)

## Browser Support

- Chrome (Latest)
- Firefox (Latest)
- Safari (Latest)
- Edge (Latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Future Enhancements

- [ ] Connect to real database (MySQL/PostgreSQL)
- [ ] User authentication and registration
- [ ] Real payment gateway integration
- [ ] Email notifications
- [ ] Product search functionality
- [ ] Wishlist feature
- [ ] Product reviews and ratings
- [ ] Admin dashboard
- [ ] Order history
- [ ] Inventory management
- [ ] Discount codes system
- [ ] Multiple language support

## Troubleshooting

### Issue: Images not loading
**Solution**: Place product images in `public/assets/images/` folder with correct filenames

### Issue: Session data not persisting
**Solution**: Ensure `session_start()` is called at the beginning of PHP files

### Issue: Cart not persisting
**Solution**: Check browser cookie settings, ensure JavaScript is enabled

### Issue: Responsive design not working
**Solution**: Verify Bootstrap CDN is loaded, check viewport meta tag in header

## Files Size Reference

- index.php: ~3 KB
- products.php: ~3 KB
- product.php: ~4 KB
- cart.php: ~5 KB
- checkout.php: ~6 KB
- order-confirmation.php: ~3 KB
- about.php: ~4 KB
- contact.php: ~4 KB
- style.css: ~9 KB
- app.js: ~12 KB
- header.php & footer.php: ~5 KB
- Database config files: ~2 KB

## Total Project Size: ~60 KB (without images)

## Credits

- Bootstrap 5: https://getbootstrap.com
- Font Awesome: https://fontawesome.com
- Icons and Design: Custom

## License

This project is created for educational purposes. You are free to modify and use it for your studies.

## Support

For questions or issues:
1. Check the troubleshooting section
2. Review the code comments
3. Test in different browsers
4. Check browser console for JavaScript errors

## Changelog

### Version 1.0 (Initial Release)
- ✅ All minimum requirements implemented
- ✅ Fully responsive design
- ✅ Complete shopping cart system
- ✅ Checkout and order confirmation
- ✅ All required pages created
- ✅ Professional documentation

---

**Project Status**: ✅ Complete and Ready for Deployment

**Last Updated**: March 2026
