<?php
session_start();
require 'src/config/products.php';
?>
<?php include 'src/includes/header.php'; ?>

<div class="hero-section">
    <div class="hero-content">
        <h1>Welcome to TechStore</h1>
        <p>Discover the latest technology and accessories</p>
        <a href="products.php" class="btn btn-primary btn-lg">Shop Now</a>
    </div>
</div>

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="mb-4">Featured Products</h2>
        </div>
    </div>

    <div class="row">
        <?php 
        $featured = array_slice($products, 0, 6);
        foreach($featured as $p): 
        ?>
        <div class="col-6 col-md-4 mb-4">
            <div class="card h-100 product-card">
                <div class="product-image-wrapper">
                    <img src="public/assets/images/<?php echo htmlspecialchars($p['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['name']); ?>">
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>
                    <p class="text-muted small"><?php echo htmlspecialchars($p['category']); ?></p>
                    <p class="card-text mb-2 flex-grow-1"><?php echo htmlspecialchars(substr($p['description'], 0, 60)) . '...'; ?></p>
                    <p class="card-text fw-bold text-primary">$<?php echo number_format($p['price'], 2); ?></p>
                    <div class="mt-auto">
                        <a href="product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary me-2">View</a>
                        <button class="btn btn-sm btn-primary add-to-cart-btn" data-id="<?php echo $p['id']; ?>">
                            <i class="fas fa-shopping-cart"></i> Add
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row mt-5">
        <div class="col-12 text-center">
            <a href="products.php" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</div>

<div class="features-section bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
                <h5>Fast Shipping</h5>
                <p>Free shipping on orders over $50</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                <h5>Secure Payments</h5>
                <p>Your payment information is safe and secure</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <i class="fas fa-undo fa-3x text-primary mb-3"></i>
                <h5>Easy Returns</h5>
                <p>30-day return policy on all products</p>
            </div>
        </div>
    </div>
</div>

<?php include 'src/includes/footer.php'; ?>
