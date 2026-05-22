<?php
$page_title = "Summer Collection";
include 'includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h1><i class="fas fa-sun"></i> Summer Online Shop</h1>
        <p>Discover the latest summer collection • Free shipping on orders over $50</p>
        <div class="hero-buttons">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
            <?php else: ?>
                <a href="register.php" class="btn btn-primary">Get Started</a>
                <a href="login.php" class="btn btn-secondary">Login</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>