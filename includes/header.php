<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calculate cart item count
$cart_item_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">My Shop</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="products.php">Products</a>
                </li>
            </ul>
            <?php if (isset($_SESSION['user_id'])): ?>
                    <?php
                    // Determine the correct dashboard link based on the user's role
                    $dashboard_link = 'dashboard.php'; // Default for customers
                    if (isset($_SESSION['user_role'])) {
                        switch ($_SESSION['user_role']) {
                            case 'admin':
                                $dashboard_link = 'admin_dashboard.php';
                                break;
                            case 'vendor':
                                $dashboard_link = 'vendor_dashboard.php';
                                break;
                        }
                    }
                    ?>
                    <?php if ($_SESSION['user_role'] === 'customer'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">
                                <i class="fas fa-shopping-cart"></i> Cart 
                                <?php if ($cart_item_count > 0): ?>
                                    <span class="badge bg-primary"><?php echo $cart_item_count; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $dashboard_link; ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart 
                            <?php if ($cart_item_count > 0): ?>
                                <span class="badge bg-primary"><?php echo $cart_item_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
            </ul>
        </div>
    </div>
</nav>
<!-- Font Awesome for the cart icon -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
