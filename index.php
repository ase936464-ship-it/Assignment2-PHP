<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ShopEase - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <header class="site-header">
        <div>
            <h1>Welcome to Our Store</h1>
            <p>Great products, great prices — everything you need in one place.</p>
        </div>
    </header>

    <div class="container text-center py-5">
        <h2>Discover Our Collection</h2>
        <p class="text-muted">Browse the All Products page to see what we have in store for you.</p>
        <a href="products.php" class="btn btn-dark btn-lg mt-3">Shop Now</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
