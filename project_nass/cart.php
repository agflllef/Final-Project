<?php
session_start();
require 'src/config/products.php';

// Handle cart actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($action === 'add' && $productId > 0) {
        $quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;
        if ($quantity < 1) $quantity = 1;
        
        $existingItem = null;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] === $productId) {
                $item['quantity'] += $quantity;
                $existingItem = true;
                break;
            }
        }
        
        if (!$existingItem) {
            foreach ($products as $p) {
                if ($p['id'] === $productId) {
                    $_SESSION['cart'][] = [
                        'id' => $p['id'],
                        'name' => $p['name'],
                        'price' => $p['price'],
                        'image' => $p['image'],
                        'quantity' => $quantity
                    ];
                    break;
                }
            }
        }
        header('Location: cart.php');
        exit;
    }
    
    if ($action === 'remove' && $productId > 0) {
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($productId) {
            return $item['id'] !== $productId;
        });
        header('Location: cart.php');
        exit;
    }
    
    if ($action === 'update') {
        $quantity = isset($_POST['quantity'][$productId]) ? (int)$_POST['quantity'][$productId] : 1;
        if ($quantity < 1) $quantity = 1;
        
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] === $productId) {
                $item['quantity'] = $quantity;
                break;
            }
        }
    }
}

$cartTotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartTotal += $item['price'] * $item['quantity'];
}
?>
<?php include 'src/includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4">Shopping Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="alert alert-info" role="alert">
            Your cart is empty. <a href="products.php">Continue shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="public/assets/images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 50px; height: 50px; object-fit: cover;" class="me-3">
                                        <div>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" class="form-control" style="width: 80px;" value="<?php echo $item['quantity']; ?>" min="1" data-product-id="<?php echo $item['id']; ?>" class="quantity-input">
                                </td>
                                <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-end">
                    <a href="products.php" class="btn btn-outline-primary">Continue Shopping</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>$<?php echo number_format($cartTotal, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span><?php echo $cartTotal > 50 ? 'Free' : '$10.00'; ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax:</span>
                            <span>$<?php echo number_format($cartTotal * 0.1, 2); ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong>$<?php 
                                $shipping = $cartTotal > 50 ? 0 : 10;
                                $tax = $cartTotal * 0.1;
                                $total = $cartTotal + $shipping + $tax;
                                echo number_format($total, 2); 
                            ?></strong>
                        </div>
                        <a href="checkout.php" class="btn btn-primary w-100">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'src/includes/footer.php'; ?>
