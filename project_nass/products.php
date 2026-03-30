<?php
session_start();
require 'src/config/products.php';

$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$filteredProducts = $products;

if ($category !== 'all') {
    $filteredProducts = array_filter($products, function($p) use ($category) {
        return $p['category'] === $category;
    });
}

$categories = array_unique(array_column($products, 'category'));
?>
<?php include 'src/includes/header.php'; ?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2>All Products</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0">Filter by Category</h6>
                </div>
                <div class="card-body">
                    <a href="products.php" class="btn btn-outline-primary w-100 mb-2 <?php echo $category === 'all' ? 'active' : ''; ?>">All</a>
                    <?php foreach($categories as $cat): ?>
                    <a href="products.php?category=<?php echo urlencode($cat); ?>" 
                       class="btn btn-outline-primary w-100 mb-2 <?php echo $category === $cat ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row">
                <?php foreach($filteredProducts as $p): ?>
                <div class="col-6 col-lg-4 mb-4">
                    <div class="card h-100 product-card">
                        <div class="product-image-wrapper">
                            <img src="public/assets/images/<?php echo htmlspecialchars($p['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['name']); ?>">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>
                            <p class="text-muted small"><?php echo htmlspecialchars($p['category']); ?></p>
                            <p class="card-text mb-2">$<?php echo number_format($p['price'], 2); ?></p>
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
        </div>
    </div>
</div>

<?php include 'src/includes/footer.php'; ?>
