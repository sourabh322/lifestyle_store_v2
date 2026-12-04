<?php
require_once("includes/common.php");
if (!isset($_SESSION['email'])) {
    header('location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Settings | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container-xl">
        <h1>⚙️ Account Settings</h1>
        <p>Manage your account preferences.</p>
    </div>
</div>

<div class="container-xl" style="padding-bottom:60px;">
    <div style="display:grid; grid-template-columns:260px 1fr; gap:28px; align-items:start;">

        <!-- Sidebar -->
        <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); overflow:hidden;">
            <div style="padding:20px; border-bottom:1px solid var(--border);">
                <div style="font-size:2.5rem; text-align:center; margin-bottom:8px;">👤</div>
                <div style="text-align:center; font-weight:700;"><?= htmlspecialchars($_SESSION['name'] ?? 'User') ?></div>
                <div style="text-align:center; font-size:.82rem; color:var(--text-muted);"><?= htmlspecialchars($_SESSION['email']) ?></div>
            </div>
            <div style="padding:12px 0;">
                <a href="products.php" style="display:flex; align-items:center; gap:10px; padding:10px 20px; color:var(--text-secondary); font-size:.88rem; font-weight:500;">🏪 Shop</a>
                <a href="cart.php" style="display:flex; align-items:center; gap:10px; padding:10px 20px; color:var(--text-secondary); font-size:.88rem; font-weight:500;">🛒 Cart</a>
                <a href="orderhistory.php" style="display:flex; align-items:center; gap:10px; padding:10px 20px; color:var(--text-secondary); font-size:.88rem; font-weight:500;">📦 Orders</a>
                <a href="settings.php" style="display:flex; align-items:center; gap:10px; padding:10px 20px; color:var(--primary); font-weight:600; font-size:.88rem; background:var(--primary-light);">⚙️ Settings</a>
                <a href="logout_script.php" style="display:flex; align-items:center; gap:10px; padding:10px 20px; color:var(--danger); font-size:.88rem; font-weight:500;">👋 Logout</a>
            </div>
        </div>

        <!-- Main content -->
        <div>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert-custom alert-danger" style="margin-bottom:20px;">❌ <?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert-custom alert-success" style="margin-bottom:20px;">✅ <?= htmlspecialchars($_GET['success']) ?></div>
            <?php endif; ?>

            <div class="settings-card">
                <h4>🔑 Change Password</h4>
                <form action="settings_script.php" method="POST">
                    <div class="form-group-custom">
                        <label>Current Password</label>
                        <input type="password" class="form-control-custom" name="old-password" placeholder="Your current password" required>
                    </div>
                    <div class="form-group-custom">
                        <label>New Password</label>
                        <input type="password" class="form-control-custom" name="password" placeholder="New password" required>
                    </div>
                    <div class="form-group-custom">
                        <label>Confirm New Password</label>
                        <input type="password" class="form-control-custom" name="password1" placeholder="Re-enter new password" required>
                    </div>
                    <button type="submit" class="btn-auth" style="max-width:200px; margin-top:8px;">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
