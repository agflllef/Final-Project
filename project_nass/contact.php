<?php
session_start();

$successMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $subject = isset($_POST['subject']) ? $_POST['subject'] : '';
    $message = isset($_POST['message']) ? $_POST['message'] : '';
    
    if ($name && $email && $subject && $message) {
        $successMessage = 'Thank you for your message! We will get back to you soon.';
        // In a real application, you would send this to a database or email service
    }
}
?>
<?php include 'src/includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-2">Contact Us</h2>
    <p class="text-muted mb-4">We'd love to hear from you. Get in touch with us today!</p>

    <div class="row">
        <div class="col-md-8">
            <?php if ($successMessage): ?>
            <div class="alert alert-success" role="alert">
                <?php echo htmlspecialchars($successMessage); ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="mb-4">
                <div class="mb-3">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Subject *</label>
                    <input type="text" class="form-control" id="subject" name="subject" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message *</label>
                    <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        <strong><i class="fas fa-map-marker-alt text-primary me-2"></i>Address:</strong><br>
                        123 Tech Street<br>
                        Silicon Valley, CA 94025
                    </p>
                    <p class="mb-3">
                        <strong><i class="fas fa-phone text-primary me-2"></i>Phone:</strong><br>
                        +1 (555) 123-4567
                    </p>
                    <p class="mb-3">
                        <strong><i class="fas fa-envelope text-primary me-2"></i>Email:</strong><br>
                        ahmedghareepweqina@gmail.com
                    </p>
                    <p>
                        <strong><i class="fas fa-clock text-primary me-2"></i>Hours:</strong><br>
                        Mon - Fri: 9 AM - 6 PM<br>
                        Sat - Sun: 10 AM - 4 PM
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Follow Us</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary"><i class="fab fa-facebook me-2"></i>Facebook</button>
                        <button class="btn btn-outline-info"><i class="fab fa-twitter me-2"></i>Twitter</button>
                        <button class="btn btn-outline-danger"><i class="fab fa-instagram me-2"></i>Instagram</button>
                        <button class="btn btn-outline-dark"><i class="fab fa-youtube me-2"></i>YouTube</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'src/includes/footer.php'; ?>
