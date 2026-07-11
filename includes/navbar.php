<?php
// Make sure session is available wherever navbar is included
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar-custom d-flex justify-content-between align-items-center">
    <a href="index.php" class="brand">ShopEase</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="products.php">All Products</a>
        <a href="account.php">Account</a>
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </div>
</nav>
