<?php
require("includes/common.php");
if (isset($_SESSION['email'])) {
    header('location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card animate-up">
        <div class="auth-card-header">
            <div style="font-size:2.5rem; margin-bottom:8px;">🔑</div>
            <h2>Welcome Back</h2>
            <p>Sign in to your Lifestyle account</p>
        </div>
        <div class="auth-card-body">
            <?php if (isset($_GET['error'])): ?>
                <div class="alert-custom alert-danger">
                    ❌ <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <form action="login_submit.php" method="POST">
                <div class="form-group-custom">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="e-mail" class="form-control-custom"
                           placeholder="you@example.com" required autofocus>
                </div>
                <div class="form-group-custom">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control-custom"
                           placeholder="Your password" required>
                </div>
                <button type="submit" name="submit" class="btn-auth">Sign In →</button>
            </form>

            <div style="text-align:center; margin-top:20px; font-size:.88rem; color:var(--text-secondary);">
                Don't have an account? <a href="signup.php" style="font-weight:600;">Create one</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
