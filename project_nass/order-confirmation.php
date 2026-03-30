<?php
session_start();

if (!isset($_SESSION['order'])) {
    header('Location: index.php');
    exit;
}

$order = $_SESSION['order'];
?>
<?php include 'src/includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-body py-5">
                    <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                    <h2 class="mt-4 mb-2">Order Confirmed!</h2>
                    <p class="text-muted mb-4">Thank you for your purchase</p>

                    <div class="alert alert-info" role="alert">
                        <strong>Order Number:</strong> ORD-<?php echo strtoupper(substr(md5($order['timestamp']), 0, 8)); ?>
                    </div>

                    <div class="text-start mb-4">
                        <h5>Order Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Shipping To:</strong><br>
                                <?php echo htmlspecialchars($order['firstName'] . ' ' . $order['lastName']); ?><br>
                                <?php echo htmlspecialchars($order['address']); ?><br>
                                <?php echo htmlspecialchars($order['city'] . ', ' . $order['state'] . ' ' . $order['zip']); ?><br>
                                <br>
                                <strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?><br>
                                <strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Order Summary:</strong><br>
                                Subtotal: $<?php echo number_format($order['cartTotal'], 2); ?><br>
                                Shipping: <?php echo $order['shipping'] == 0 ? 'Free' : '$' . number_format($order['shipping'], 2); ?><br>
                                Tax: $<?php echo number_format($order['tax'], 2); ?><br>
                                <hr>
                                <strong>Total: $<?php echo number_format($order['total'], 2); ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info" role="alert">
                        A confirmation email has been sent to <?php echo htmlspecialchars($order['email']); ?>
                    </div>

                    <a href="index.php" class="btn btn-primary btn-lg me-2">Continue Shopping</a>
                    <a href="products.php" class="btn btn-outline-primary btn-lg">View Products</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'src/includes/footer.php'; ?>
