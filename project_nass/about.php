<?php
session_start();
?>
<?php include 'src/includes/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4">About TechStore</h2>
            
            <h5 class="mt-4 mb-3">Our Story</h5>
            <p>Founded in 2020, TechStore has been committed to providing customers with the latest and greatest in technology products and accessories. What started as a small online shop has grown into a trusted destination for tech enthusiasts and professionals alike.</p>
            
            <h5 class="mt-4 mb-3">Our Mission</h5>
            <p>We believe that technology should be accessible to everyone. Our mission is to offer high-quality tech products at competitive prices, with exceptional customer service and support. We carefully curate our inventory to ensure we're offering only the best products on the market.</p>
            
            <h5 class="mt-4 mb-3">Why Choose TechStore?</h5>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Quality Products:</strong> All items are tested and certified</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Best Prices:</strong> Competitive pricing on all products</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Fast Shipping:</strong> Free shipping on orders over $50</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Excellent Support:</strong> 24/7 customer support</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Easy Returns:</strong> 30-day return policy</li>
            </ul>

            <h5 class="mt-4 mb-3">Our Team</h5>
            <p>We have a dedicated team of tech experts and customer service professionals who are passionate about helping you find the perfect products for your needs. When you shop with TechStore, you're not just buying from a company – you're joining our community of tech enthusiasts.</p>

            <h5 class="mt-4 mb-3">Contact Information</h5>
            <p>
                <strong>Email:</strong> info@techstore.com<br>
                <strong>Phone:</strong> +1 (555) 123-4567<br>
                <strong>Address:</strong> 123 Tech Street, Silicon Valley, CA 94025<br>
                <strong>Hours:</strong> Monday - Friday: 9 AM - 6 PM PST<br>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Saturday - Sunday: 10 AM - 4 PM PST
            </p>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Quick Stats</h5>
                </div>
                <div class="card-body text-center">
                    <h4 class="text-primary">50,000+</h4>
                    <p>Happy Customers</p>
                    <hr>
                    <h4 class="text-primary">1,000+</h4>
                    <p>Products Available</p>
                    <hr>
                    <h4 class="text-primary">100%</h4>
                    <p>Satisfaction Guarantee</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Newsletter</h5>
                </div>
                <div class="card-body">
                    <p class="small">Subscribe to get special offers and tech tips!</p>
                    <form>
                        <div class="mb-2">
                            <input type="email" class="form-control" placeholder="Your email" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'src/includes/footer.php'; ?>
