<?php require("includes/common.php"); ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container-xl">
        <h1>ℹ️ About Us</h1>
        <p>Our story, mission and the people behind Lifestyle Store.</p>
    </div>
</div>

<div class="container-xl" style="padding-bottom:80px;">

    <!-- Hero section -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:48px; align-items:center; padding:48px 0;" class="about-grid">
        <div class="animate-up">
            <img src="img/about-img.jpg" alt="About us" style="width:100%; border-radius:var(--radius-lg); box-shadow:var(--shadow-lg); object-fit:cover; max-height:380px;">
        </div>
        <div class="animate-up animate-up-d1">
            <div style="font-size:.75rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--primary); margin-bottom:8px;">Our Story</div>
            <h2 style="font-size:2.2rem; margin-bottom:20px;">Who We Are</h2>
            <p style="color:var(--text-secondary); line-height:1.8; margin-bottom:16px;">
                Lifestyle Store is a recognized leader in the ecommerce industry, with a steadfast commitment to success and a record of achievement that continues a tradition of delivering excellence.
            </p>
            <p style="color:var(--text-secondary); line-height:1.8; margin-bottom:24px;">
                Founded in 2015, we started with a single mission: to ease the process of ordering premium products. From those early days with just one employee, Lifestyle Store now serves thousands of customers across India.
            </p>
            <div style="display:flex; gap:32px;">
                <div>
                    <div style="font-size:2rem; font-weight:800; color:var(--primary);">10K+</div>
                    <div style="font-size:.82rem; color:var(--text-muted);">Happy Customers</div>
                </div>
                <div>
                    <div style="font-size:2rem; font-weight:800; color:var(--primary);">12+</div>
                    <div style="font-size:.82rem; color:var(--text-muted);">Premium Products</div>
                </div>
                <div>
                    <div style="font-size:2rem; font-weight:800; color:var(--primary);">3</div>
                    <div style="font-size:.82rem; color:var(--text-muted);">Categories</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-bottom:56px;" class="about-grid">
        <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:32px; box-shadow:var(--shadow-sm);" class="animate-up">
            <div style="font-size:2rem; margin-bottom:12px;">🎯</div>
            <h3 style="font-size:1.2rem; margin-bottom:12px;">Our Mission</h3>
            <p style="color:var(--text-secondary); line-height:1.8; font-size:.92rem;">
                We strive to offer our customers the lowest possible prices, the best available selection, and the utmost convenience — all in one place.
            </p>
        </div>
        <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:32px; box-shadow:var(--shadow-sm);" class="animate-up animate-up-d1">
            <div style="font-size:2rem; margin-bottom:12px;">🌟</div>
            <h3 style="font-size:1.2rem; margin-bottom:12px;">Our Vision</h3>
            <p style="color:var(--text-secondary); line-height:1.8; font-size:.92rem;">
                To make the world a more stylish, colorful, and happier place — one purchase at a time.
            </p>
        </div>
    </div>

    <!-- Core Values -->
    <div style="text-align:center; margin-bottom:32px;">
        <div style="font-size:.75rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--primary); margin-bottom:8px;">What Drives Us</div>
        <h2 style="font-size:1.8rem; margin-bottom:4px;">Our Core Principles</h2>
        <div style="width:48px; height:3px; background:var(--primary); border-radius:999px; margin:12px auto 0;"></div>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; margin-bottom:56px;">
        <?php
        $values = [
            ['👤', 'Customer Obsession',     'We start with the customer and work backwards.'],
            ['💡', 'Passion for Invention',  'We continuously innovate to improve your shopping experience.'],
            ['⚙️', 'Operational Excellence', 'We are committed to seamless, reliable service every day.'],
            ['🔭', 'Long-Term Thinking',     'We make decisions that benefit customers over the long run.'],
        ];
        foreach ($values as $v):
        ?>
        <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:28px 24px; text-align:center; box-shadow:var(--shadow-sm);" class="animate-up">
            <div style="font-size:2rem; margin-bottom:12px;"><?= $v[0] ?></div>
            <div style="font-weight:700; margin-bottom:8px; font-size:.95rem;"><?= $v[1] ?></div>
            <div style="font-size:.85rem; color:var(--text-secondary); line-height:1.6;"><?= $v[2] ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Team -->
    <div style="text-align:center; margin-bottom:32px;">
        <div style="font-size:.75rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--primary); margin-bottom:8px;">The People</div>
        <h2 style="font-size:1.8rem; margin-bottom:4px;">Meet the Team</h2>
        <div style="width:48px; height:3px; background:var(--primary); border-radius:999px; margin:12px auto 0;"></div>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:24px;">
        <?php
        $team = [
            ['img/team1.jpg', 'Vishwadutt M S', 'Founder & CEO'],
            ['img/team2.jpg', 'Design Team',    'Product & UX'],
            ['img/team.jpg',  'Tech Team',      'Engineering'],
        ];
        foreach ($team as $t):
        ?>
        <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); overflow:hidden; text-align:center; box-shadow:var(--shadow-sm);" class="animate-up">
            <img src="<?= $t[0] ?>" alt="<?= $t[1] ?>" style="width:100%; height:180px; object-fit:cover;">
            <div style="padding:18px;">
                <div style="font-weight:700; margin-bottom:4px;"><?= $t[1] ?></div>
                <div style="font-size:.82rem; color:var(--text-muted);"><?= $t[2] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
@media(max-width:768px){
    .about-grid { grid-template-columns:1fr !important; }
}
</style>
</body>
</html>
