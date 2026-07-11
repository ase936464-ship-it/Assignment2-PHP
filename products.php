<?php
session_start();

// Associative array holding all product info.
// Key   = product name
// Value = array with price, image and description
$products = [
    'Wireless Headphones' => [
        'price' => '2500',
        'img'   => 'images/1.jpeg',
        'desc'  => 'Comfortable over-ear wireless headphones with noise cancellation.'
    ],
    'Smart Watch' => [
        'price' => '1450',
        'img'   => 'images/2.jpeg',
        'desc'  => 'Track your fitness and notifications right from your wrist.'
    ],
    'Running Shoes' => [
        'price' => '899',
        'img'   => 'images/3.jpeg',
        'desc'  => 'Lightweight running shoes designed for comfort and speed.'
    ],
    'Backpack' => [
        'price' => '750',
        'img'   => 'images/4.jpeg',
        'desc'  => 'Durable backpack with laptop compartment, perfect for daily use.'
    ],
    'Sunglasses' => [
        'price' => '275',
        'img'   => 'images/5.jpeg',
        'desc'  => 'Stylish UV-protection sunglasses for sunny days.'
    ],
    'Coffee Mug' => [
        'price' => '90',
        'img'   => 'images/6.jpeg',
        'desc'  => 'Ceramic mug that keeps your coffee warm for longer.'
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ShopEase - All Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="container products-wrap">
        <h2 class="mb-4 text-center">All Products</h2>
        <div class="row g-4">
            <?php foreach ($products as $product => $values): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo htmlspecialchars($values['img']); ?>"
                             class="card-img-top" alt="<?php echo htmlspecialchars($product); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($values['desc']); ?></p>
                            <p class="product-price">EGP <?php echo htmlspecialchars($values['price']); ?></p>
                            <button class="btn btn-dark w-100">Add to Cart</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
