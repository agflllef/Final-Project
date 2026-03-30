# Product Images Setup Guide

## Where to Place Images

Place all product images in:
```
public/assets/images/
```

## Required Images

The following images are referenced in the product catalog:

1. **headphones.jpg** - Premium Wireless Headphones ($79.99)
2. **smartwatch.jpg** - Smart Watch Pro ($199.99)
3. **laptop-stand.jpg** - Laptop Stand ($49.99)
4. **usb-cable.jpg** - USB-C Cable 3-pack ($19.99)
5. **charger.jpg** - Portable Phone Charger ($34.99)
6. **mouse.jpg** - Wireless Mouse ($29.99)
7. **keyboard.jpg** - Mechanical Keyboard ($99.99)
8. **screen-protector.jpg** - Phone Screen Protector 2-pack ($9.99)

## Image Specifications

### Recommended Dimensions
- **Display Size**: 400x300 pixels
- **Aspect Ratio**: 4:3
- **Format**: JPG, PNG, or WebP

### File Size
- **Optimal**: 50-150 KB per image
- **Maximum**: 500 KB per image
- **Recommended**: Use compression tools to optimize

### Naming Convention
- All lowercase
- Use hyphens for spaces
- Extension: .jpg, .png, or .webp
- Example: `laptop-stand.jpg`

## How to Get Free Images

### Option 1: Using Placeholder Images (Fast)
Generate placeholder images for testing:

```html
<!-- Direct URL for placeholder -->
https://via.placeholder.com/400x300?text=Product+Name

<!-- In HTML -->
<img src="https://via.placeholder.com/400x300?text=Headphones" alt="Headphones">
```

### Option 2: Stock Photo Websites

**Unsplash** (https://unsplash.com)
- Free high-quality images
- No registration required
- No attribution usually required search: "smartphone", "laptop", "tech"

**Pexels** (https://pexels.com)
- Free stock photos
- High resolution
- Search: "electronics", "gadgets", "accessories"

**Pixabay** (https://pixabay.com)
- Over 3 million free images
- No login required
- Search: "tech products", "gadgets"

**Freepik** (https://freepik.com)
- Free sections available
- Good for product mockups
- Search: "electronic products"

### Option 3: Create Your Own Images
If you have your own products:
- Take photos with a smartphone
- Use simple white background
- Ensure good lighting
- Resize to 400x300 pixels

## Image Optimization Tools

### Online Compressors
- **TinyPNG**: https://tinypng.com (JPG & PNG)
- **Compressor.io**: https://compressor.io (JPG, PNG, WebP)
- **OptimizeImages**: https://www.optimizeimages.com/

### Command Line Tools
```bash
# Using ImageMagick
convert input.jpg -resize 400x300 -quality 80 output.jpg

# Using FFmpeg for WebP
ffmpeg -i input.jpg -crf 80 output.webp
```

### Desktop Applications
- **ImageOptim** (macOS)
- **FileOptimizer** (Windows)
- **Converseen** (Cross-platform)

## Step-by-Step: Adding Images

### Using a Placeholder Service
1. Images will display from placeholder service automatically
2. No need to place files in folder
3. Good for testing and demo

### Using Local Files

**Windows Users:**
1. Create folder: `public\assets\images\`
2. Download or place your images
3. Name them as per the list above
4. Access via `public/assets/images/filename.jpg`

**Linux/Mac Users:**
```bash
cd public/assets/
mkdir -p images
# Place image files here
chmod 644 images/*.jpg
```

## Quick Setup Script

### Create Test Images (Using Placeholder Service)
The code already uses placeholder images for testing:
```php
// Modify src/config/products.php to use placeholder URLs
'image' => 'https://via.placeholder.com/400x300?text=Headphones'
```

### Download Sample Images

**Quick Script to Download Free Images:**
```bash
#!/bin/bash
cd public/assets/images/

# Download sample tech images from Pexels API
wget "https://images.pexels.com/photos/3862632/pexels-photo-3862632.jpeg" -O headphones.jpg
wget "https://images.pexels.com/photos/788946/pexels-photo-788946.jpeg" -O smartwatch.jpg
wget "https://images.pexels.com/photos/18105/pexels-photo.jpg" -O laptop-stand.jpg
wget "https://images.pexels.com/photos/5632399/pexels-photo-5632399.jpeg" -O usb-cable.jpg
wget "https://images.pexels.com/photos/788946/pexels-photo-788946.jpeg" -O charger.jpg
wget "https://images.pexels.com/photos/8570508/pexels-photo-8570508.jpeg" -O mouse.jpg
wget "https://images.pexels.com/photos/34695/nature-natural-beauty-natural-light.jpg" -O keyboard.jpg
wget "https://images.pexels.com/photos/788946/pexels-photo-788946.jpeg" -O screen-protector.jpg
```

## Image Path Examples

### From HTML
```html
<!-- In your PHP files -->
<img src="public/assets/images/headphones.jpg" alt="Headphones">

<!-- The code uses relative paths like this -->
<?php echo htmlspecialchars($product['image']); ?>
<!-- Which becomes: headphones.jpg -->
```

### From CSS
```css
/* In style.css */
background-image: url('../assets/images/product.jpg');
```

### From JavaScript
```javascript
// Dynamic image loading
const img = new Image();
img.src = 'public/assets/images/smartwatch.jpg';
```

## Troubleshooting Images

### Images Not Showing

**Check 1: File Location**
```
✓ Correct:   public/assets/images/headphones.jpg
✗ Wrong:     public/images/headphones.jpg
✗ Wrong:     assets/images/headphones.jpg
```

**Check 2: Filename Spelling**
- Make sure filename matches exactly
- Use lowercase
- Correct extension (.jpg, not .JPG)

**Check 3: File Permissions**
```bash
# Linux/Mac - Make images readable
chmod 644 public/assets/images/*
```

**Check 4: Server Configuration**
- Verify public folder is accessible
- Check server allows file access
- Verify MIME types are correct

### Images Loading Slowly

**Solutions:**
1. Compress images (tools above)
2. Use CDN for images
3. Implement lazy loading
4. Convert to WebP format

### Images Distorted

**Solutions:**
1. Maintain aspect ratio (4:3)
2. Don't force image dimensions
3. Use proper CSS: `object-fit: cover;`

## Using Placeholder Images for Testing

The project code already supports placeholder images:

### Option A: Use Direct Placeholders
```php
'image' => 'https://via.placeholder.com/400x300/007bff/ffffff?text=Product+Name'
```

### Option B: Mix Local and Placeholders
```php
'image' => file_exists("public/assets/images/product.jpg") 
    ? 'product.jpg'
    : 'https://via.placeholder.com/400x300'
```

## Image Gallery Features

To add more images per product (future enhancement):
```php
'images' => [
    'main' => 'headphones-main.jpg',
    'gallery' => [
        'headphones-1.jpg',
        'headphones-2.jpg',
        'headphones-3.jpg'
    ]
]
```

## CDN Alternative

For faster image delivery, use image CDN:

**Cloudinary Example:**
```php
'image' => 'https://res.cloudinary.com/demo/image/upload/w_400,h_300,c_fill/path/to/image.jpg'
```

**Imgix Example:**
```php
'image' => 'https://your-domain.imgix.net/image.jpg?w=400&h=300&fit=crop'
```

## Final Checklist

- [ ] Create or download 8 product images
- [ ] Place images in `public/assets/images/`
- [ ] Name images exactly as specified
- [ ] Optimize images (compress)
- [ ] Set correct permissions (644)
- [ ] Test image display in browser
- [ ] Verify responsive display
- [ ] Check on mobile devices
- [ ] All images load within 2 seconds

---

**Note**: If the above steps are too time-consuming, the application works with placeholder images for testing purposes. Actual product images can be added later before deployment.
