<?php
session_start();

$errors = [];
$success = '';

// ================== CASE 2: Already logged in -> show profile form ==================
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['profile_submit'])) {

        $username  = trim($_POST['username'] ?? '');
        $password  = trim($_POST['password'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $facebook  = trim($_POST['facebook'] ?? '');
        $twitter   = trim($_POST['twitter'] ?? '');
        $instagram = trim($_POST['instagram'] ?? '');

        // Username: required, letters/numbers/underscore, 3-20 chars
        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
            $errors['username'] = 'Username must be 3-20 characters (letters, numbers, underscore only).';
        }

        // Password: required, min 6 chars
        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }

        // Email
        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        // Phone: required, 10-11 digits
        if ($phone === '') {
            $errors['phone'] = 'Phone number is required.';
        } elseif (!preg_match('/^[0-9]{10,11}$/', $phone)) {
            $errors['phone'] = 'Phone number must be 10-11 digits.';
        }

        // Facebook URL
        if ($facebook === '') {
            $errors['facebook'] = 'Facebook account URL is required.';
        } elseif (!filter_var($facebook, FILTER_VALIDATE_URL) || stripos($facebook, 'facebook.com') === false) {
            $errors['facebook'] = 'Please enter a valid Facebook URL (e.g. https://facebook.com/username).';
        }

        // Twitter URL
        if ($twitter === '') {
            $errors['twitter'] = 'Twitter (X) account URL is required.';
        } elseif (!filter_var($twitter, FILTER_VALIDATE_URL) || (stripos($twitter, 'twitter.com') === false && stripos($twitter, 'x.com') === false)) {
            $errors['twitter'] = 'Please enter a valid Twitter/X URL (e.g. https://twitter.com/username).';
        }

        // Instagram URL
        if ($instagram === '') {
            $errors['instagram'] = 'Instagram account URL is required.';
        } elseif (!filter_var($instagram, FILTER_VALIDATE_URL) || stripos($instagram, 'instagram.com') === false) {
            $errors['instagram'] = 'Please enter a valid Instagram URL (e.g. https://instagram.com/username).';
        }

        if (empty($errors)) {
            $_SESSION['username']  = $username;
            $_SESSION['password']  = $password; // NOTE: plain text for simplicity of this assignment
            $_SESSION['email']     = $email;
            $_SESSION['phone']     = $phone;
            $_SESSION['facebook']  = $facebook;
            $_SESSION['twitter']   = $twitter;
            $_SESSION['instagram'] = $instagram;
            $_SESSION['profile_complete'] = true;

            header('Location: index.php');
            exit;
        }
    }
}
// ================== CASE 1: New user -> show login form ==================
else {

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {

        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }

        if (empty($errors)) {
            $_SESSION['email']    = $email;
            $_SESSION['password'] = $password; // NOTE: plain text for simplicity of this assignment
            $_SESSION['loggedin'] = true;

            header('Location: products.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ShopEase - Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="form-wrap">

        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>

            <!-- CASE 2: Complete profile form -->
            <h3 class="mb-4 text-center">Complete Your Profile</h3>

            <form method="POST" action="account.php" novalidate>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control"
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    <?php if (isset($errors['username'])): ?>
                        <div class="error-msg"><?php echo $errors['username']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                    <?php if (isset($errors['password'])): ?>
                        <div class="error-msg"><?php echo $errors['password']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    <?php if (isset($errors['email'])): ?>
                        <div class="error-msg"><?php echo $errors['email']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    <?php if (isset($errors['phone'])): ?>
                        <div class="error-msg"><?php echo $errors['phone']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Facebook Account URL</label>
                    <input type="text" name="facebook" class="form-control"
                           value="<?php echo htmlspecialchars($_POST['facebook'] ?? ''); ?>">
                    <?php if (isset($errors['facebook'])): ?>
                        <div class="error-msg"><?php echo $errors['facebook']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Twitter Account URL</label>
                    <input type="text" name="twitter" class="form-control"
                           value="<?php echo htmlspecialchars($_POST['twitter'] ?? ''); ?>">
                    <?php if (isset($errors['twitter'])): ?>
                        <div class="error-msg"><?php echo $errors['twitter']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Instagram Account URL</label>
                    <input type="text" name="instagram" class="form-control"
                           value="<?php echo htmlspecialchars($_POST['instagram'] ?? ''); ?>">
                    <?php if (isset($errors['instagram'])): ?>
                        <div class="error-msg"><?php echo $errors['instagram']; ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" name="profile_submit" class="btn btn-dark w-100">Save Profile</button>
            </form>

        <?php else: ?>

            <!-- CASE 1: Login form -->
            <h3 class="mb-4 text-center">Login to Your Account</h3>

            <form method="POST" action="account.php" novalidate>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    <?php if (isset($errors['email'])): ?>
                        <div class="error-msg"><?php echo $errors['email']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                    <?php if (isset($errors['password'])): ?>
                        <div class="error-msg"><?php echo $errors['password']; ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" name="login_submit" class="btn btn-dark w-100">Login</button>
            </form>

        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
