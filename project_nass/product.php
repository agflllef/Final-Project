<?php
session_start();
require 'src/config/products.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

foreach($products as $p) {
    if ($p['id'] === $id) {
        $product = $p;
        break;
    }
}

if (!$product) {
    header('Location: products.php');
    exit;
}
?>
<?php include 'src/includes/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-6 mb-4">
            <img src="public/assets/images/<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="col-md-6">
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
            <p class="text-muted"><?php echo htmlspecialchars($product['category']); ?></p>
            
            <div class="mb-4">
                <p class="h4 text-primary">$<?php echo number_format($product['price'], 2); ?></p>
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star-half-alt text-warning"></i>
                    <span class="ms-2 text-muted">(324 reviews)</span>
                </div>
            </div>

            <p class="mb-4"><?php echo htmlspecialchars($product['description']); ?></p>

            <div class="mb-4">
                <label for="quantity" class="form-label">Quantity:</label>
                <input type="number" id="quantity" class="form-control" style="width: 100px;" value="1" min="1">
            </div>

            <button class="btn btn-primary btn-lg me-2 add-to-cart-btn" data-id="<?php echo $product['id']; ?>">
                <i class="fas fa-shopping-cart"></i> Add to Cart
            </button>
            <button class="btn btn-outline-secondary btn-lg">
                <i class="fas fa-heart"></i> Add to Wishlist
            </button>

            <div class="mt-5">
                <h5>Product Details</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><strong>SKU:</strong> TEC-<?php echo str_pad($product['id'], 4, '0', STR_PAD_LEFT); ?></li>
                    <li class="mb-2"><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></li>
                    <li class="mb-2"><strong>Availability:</strong> <span class="badge bg-success">In Stock</span></li>
                    <li class="mb-2"><strong>Shipping:</strong> Free on orders over $50</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h5>Customer Reviews</h5>
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6>John Doe</h6>
                        <div class="text-warning">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="card-text">Great product! Highly recommend.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'src/includes/footer.php'; ?>
