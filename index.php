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
    <title>Welcome | Lifestyle Store</title>
    <meta name="description" content="Shop premium cameras, watches and shirts at the best prices.">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    <script>
        // Apply dark theme immediately to prevent flash
        (function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();
    </script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<!-- Hero Banner -->
<section id="banner_image">
    <div id="banner_content">
        <p style="font-size:.8rem; font-weight:700; letter-spacing:3px; text-transform:uppercase; opacity:.7; margin-bottom:8px;">⭐ Premium Quality</p>
        <h1>We Sell<br>Lifestyle.</h1>
        <p>Flat 40% OFF on premium brands — cameras, watches & fashion.</p>
        <a href="signup.php" class="btn-hero">Shop Now →</a>
        <a href="login.php" style="color:rgba(255,255,255,.7); font-size:.9rem; margin-left:20px; display:inline-block; margin-top:8px;">Already have an account? Log in</a>
    </div>
</section>

<!-- Categories -->
<div class="container-xl">
    <div class="section-header">
        <div class="eyebrow">Explore</div>
        <h2>Shop by Category</h2>
        <p>Curated collections handpicked for the discerning lifestyle.</p>
        <div class="section-divider"></div>
    </div>

    <div class="category-grid">
        <a href="login.php" style="text-decoration:none;" class="animate-up">
            <div class="category-card">
                <img src="img/1.jpg" alt="Cameras" loading="lazy">
                <div class="overlay">
                    <h3>📷 Cameras</h3>
                    <p>DSLR & Mirrorless from top brands</p>
                </div>
            </div>
        </a>
        <a href="login.php" style="text-decoration:none;" class="animate-up animate-up-d1">
            <div class="category-card">
                <img src="img/10.jpg" alt="Watches" loading="lazy">
                <div class="overlay">
                    <h3>⌚ Watches</h3>
                    <p>Original timepieces from Titan, HMT & more</p>
                </div>
            </div>
        </a>
        <a href="login.php" style="text-decoration:none;" class="animate-up animate-up-d2">
            <div class="category-card">
                <img src="img/13.jpg" alt="Shirts" loading="lazy">
                <div class="overlay">
                    <h3>👔 Shirts</h3>
                    <p>Premium fashion — H&W, Luis Phil & more</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Why Choose Us -->
    <div class="section-header" style="padding-top:0;">
        <div class="eyebrow">Why Us</div>
        <h2>The Lifestyle Promise</h2>
        <div class="section-divider"></div>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:24px; padding-bottom:60px;">
        <?php
        $features = [
            ['🚚','Free Delivery','On all orders above ₹500'],
            ['🔒','Secure Payments','Multiple payment methods'],
            ['↩️','Easy Returns','Hassle-free 7-day returns'],
            ['⭐','Top Brands','Curated premium products'],
        ];
        foreach ($features as $f): ?>
        <div class="animate-up" style="text-align:center; padding:28px 20px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">
            <div style="font-size:2rem; margin-bottom:12px;"><?= $f[0] ?></div>
            <div style="font-weight:700; margin-bottom:4px;"><?= $f[1] ?></div>
            <div style="font-size:.85rem; color:var(--text-secondary);"><?= $f[2] ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
