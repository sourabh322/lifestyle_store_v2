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
    <title>Sign Up | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="auth-wrapper" style="padding:60px 16px;">
    <div class="auth-card animate-up" style="max-width:520px;">
        <div class="auth-card-header">
            <div style="font-size:2.5rem; margin-bottom:8px;">✍️</div>
            <h2>Create Account</h2>
            <p>Join Lifestyle Store today</p>
        </div>
        <div class="auth-card-body">
            <?php if (isset($_GET['m1'])): ?>
                <div class="alert-custom alert-warning">⚠️ <?= htmlspecialchars($_GET['m1']) ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['m2'])): ?>
                <div class="alert-custom alert-warning">⚠️ <?= htmlspecialchars($_GET['m2']) ?></div>
            <?php endif; ?>

            <form action="signup_script.php" method="POST">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0 16px;">
                    <div class="form-group-custom" style="grid-column:1/-1;">
                        <label>Full Name</label>
                        <input class="form-control-custom" name="name" placeholder="Your full name"
                               required pattern="^[A-Za-z\s]{1,}[\.]{0,1}[A-Za-z\s]{0,}$" autofocus>
                    </div>
                    <div class="form-group-custom" style="grid-column:1/-1;">
                        <label>Email Address</label>
                        <input type="email" class="form-control-custom" name="e-mail"
                               placeholder="you@example.com" required
                               pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$">
                    </div>
                    <div class="form-group-custom">
                        <label>Password</label>
                        <input type="password" class="form-control-custom" name="password"
                               placeholder="Min 8 chars, A-Z, a-z, 0-9"
                               title="Password must be 8+ characters including uppercase, lowercase and number"
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required>
                    </div>
                    <div class="form-group-custom">
                        <label>Phone Number</label>
                        <input type="text" class="form-control-custom" name="contact"
                               placeholder="10-digit number" maxlength="10" required>
                    </div>
                    <div class="form-group-custom">
                        <label>City</label>
                        <input type="text" class="form-control-custom" name="city" placeholder="Your city" required>
                    </div>
                    <div class="form-group-custom">
                        <label>Address</label>
                        <input type="text" class="form-control-custom" name="address" placeholder="Street address" required>
                    </div>
                </div>
                <button type="submit" name="submit" class="btn-auth">Create Account →</button>
            </form>

            <div style="text-align:center; margin-top:20px; font-size:.88rem; color:var(--text-secondary);">
                Already have an account? <a href="login.php" style="font-weight:600;">Log in</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
