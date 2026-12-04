<?php
require("includes/common.php");
include 'includes/check-if-added.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<div class="page-hero">
    <div class="container-xl">
        <h1>🛍️ Our Collection</h1>
        <p>Cameras, Watches & Shirts — all in one place, at unbeatable prices.</p>
    </div>
</div>

<div class="container-xl" id="content">

    <?php
    $products = [
        'cameras' => [
            'icon' => '📷', 'label' => 'Cameras',
            'items' => [
                ['id'=>1,'name'=>'Canon EOS','price'=>36000,'img'=>'5.jpg'],
                ['id'=>2,'name'=>'Nikon DSLR','price'=>40000,'img'=>'2.jpg'],
                ['id'=>3,'name'=>'Sony DSLR','price'=>45000,'img'=>'3.jpg'],
                ['id'=>4,'name'=>'Olympus DSLR','price'=>50000,'img'=>'4.jpg'],
            ]
        ],
        'watches' => [
            'icon' => '⌚', 'label' => 'Watches',
            'items' => [
                ['id'=>5,'name'=>'Titan Model #301','price'=>13000,'img'=>'18.jpg'],
                ['id'=>6,'name'=>'Titan Model #201','price'=>3000,'img'=>'19.jpg'],
                ['id'=>7,'name'=>'HMT Milan','price'=>8000,'img'=>'20.jpg'],
                ['id'=>8,'name'=>'Faber Luba #111','price'=>18000,'img'=>'21.jpg'],
            ]
        ],
        'shirts' => [
            'icon' => '👔', 'label' => 'Shirts',
            'items' => [
                ['id'=>9,'name'=>'H&W Classic','price'=>800,'img'=>'22.jpg'],
                ['id'=>10,'name'=>'Luis Phil','price'=>1000,'img'=>'23.jpg'],
                ['id'=>11,'name'=>'John Zok','price'=>1500,'img'=>'24.jpg'],
                ['id'=>12,'name'=>'Jhalsani','price'=>1300,'img'=>'25.jpg'],
            ]
        ],
    ];

    foreach ($products as $catKey => $cat):
    ?>
    <div id="<?= $catKey ?>">
        <div class="cat-heading">
            <h3>
                <span class="cat-icon"><?= $cat['icon'] ?></span>
                <?= $cat['label'] ?>
            </h3>
        </div>

        <div class="products-grid">
            <?php foreach ($cat['items'] as $p): ?>
            <div class="product-card animate-up">
                <div class="card-img-wrap">
                    <img src="img/<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
                    <span class="badge-category"><?= $cat['label'] ?></span>
                </div>
                <div class="card-body">
                    <div class="card-title"><?= htmlspecialchars($p['name']) ?></div>
                    <div class="card-price">
                        <span class="currency">₹</span><?= number_format($p['price']) ?>
                    </div>
                    <div class="card-actions">
                        <?php if (!isset($_SESSION['email'])): ?>
                            <a href="login.php" class="btn-primary-custom">🔑 Login to Buy</a>
                        <?php elseif (check_if_added_to_cart($p['id'])): ?>
                            <div class="btn-success-custom">✅ In Cart</div>
                        <?php else: ?>
                            <a href="cart-add.php?id=<?= $p['id'] ?>"
                               class="btn-primary-custom"
                               onclick="showToast('Added!','<?= htmlspecialchars($p['name']) ?> added to your cart.','success')">
                               🛒 Add to Cart
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>

    <div style="height:48px;"></div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
