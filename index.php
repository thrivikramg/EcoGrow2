<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoGrow</title>
    <meta name="description" content="EcoGrow is a full-stack, eco-themed eCommerce and community platform.">
    <meta name="keywords" content="ecogrow, ecommerce, plants, eco-friendly, community, gardening, sustainability, green products, online store, plant-based, eco-awareness, Built with Flatlogic Generator">
    <meta property="og:title" content="EcoGrow">
    <meta property="og:description" content="EcoGrow is a full-stack, eco-themed eCommerce and community platform.">
    <meta property="og:image" content="">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/custom.css?v=<?php echo time(); ?>">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <header class="hero">
        <div class="container">
            <h1>Embrace a Greener Lifestyle</h1>
            <p>Discover sustainable products and join our community of eco-enthusiasts.</p>
            <a href="products.php" class="btn btn-success btn-lg">Shop Now</a>
        </div>
    </header>

    <main class="container my-5">
        <section id="products" class="mb-5">
            <h2 class="section-title">Best Selling Products</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card product-card">
                        <img src="https://images.pexels.com/photos/998521/pexels-photo-998521.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" class="card-img-top" alt="Product 1">
                        <div class="card-body">
                            <h5 class="card-title">Organic Houseplant</h5>
                            <p class="card-text">$25.00</p>
                            <a href="#" class="btn btn-success"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card product-card">
                        <img src="https://images.pexels.com/photos/1002703/pexels-photo-1002703.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" class="card-img-top" alt="Product 2">
                        <div class="card-body">
                            <h5 class="card-title">Biodegradable Pots</h5>
                            <p class="card-text">$15.00</p>
                            <a href="#" class="btn btn-success"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card product-card">
                        <img src="https://images.pexels.com/photos/2252584/pexels-photo-2252584.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" class="card-img-top" alt="Product 3">
                        <div class="card-body">
                            <h5 class="card-title">Compost Bin</h5>
                            <p class="card-text">$50.00</p>
                            <a href="#" class="btn btn-success"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="blog" class="mb-5">
            <h2 class="section-title">From Our Blog</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card blog-card">
                        <img src="https://images.pexels.com/photos/1671650/pexels-photo-1671650.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" class="card-img-top" alt="Blog 1">
                        <div class="card-body">
                            <h5 class="card-title">The Ultimate Guide to Urban Gardening</h5>
                            <p class="card-text">Learn how to create a thriving garden in a small space.</p>
                            <a href="#" class="btn btn-outline-success">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card blog-card">
                        <img src="https://images.pexels.com/photos/3094215/pexels-photo-3094215.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" class="card-img-top" alt="Blog 2">
                        <div class="card-body">
                            <h5 class="card-title">5 Easy-to-Grow Herbs for Your Kitchen</h5>
                            <p class="card-text">Fresh herbs are just a windowsill away. Here's how to start.</p>
                            <a href="#" class="btn btn-outline-success">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tips" class="mb-5">
            <div class="daily-tip">
                <h2 class="section-title">Daily Eco Tip</h2>
                <p class="lead">"Reduce your carbon footprint by choosing to walk or bike for short trips. It's good for you and the planet!"</p>
            </div>
        </section>

    </main>

    <footer id="contact" class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>&copy; 2025 EcoGrow. All Rights Reserved.</p>
            <p>
                <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>
</body>
</html>