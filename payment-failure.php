<?php
require("includes/common.php");
if (!isset($_SESSION['email'])) { header('location: login.php'); exit; }
$error = htmlspecialchars($_GET['error'] ?? 'unknown');
$messages = [
    'empty_cart'        => 'Your cart is empty. Please add items before checking out.',
    'invalid_method'    => 'Please select a valid payment method.',
    'processing_failed' => 'A technical error occurred while processing your payment. Please try again.',
];
$msg = $messages[$error] ?? 'Something went wrong with your payment.';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Failed | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div style="min-height:calc(100vh - var(--nav-height)); display:flex; align-items:center; justify-content:center; padding:40px 16px;">
    <div style="max-width:520px; width:100%; text-align:center;" class="animate-up">
        <div style="font-size:4rem; margin-bottom:16px;">❌</div>
        <h1 style="font-size:1.8rem; font-weight:800; margin-bottom:10px;">Payment Failed</h1>
        <p style="color:var(--text-secondary); margin-bottom:32px; font-size:.95rem;"><?= $msg ?></p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <a href="checkout.php" style="background:var(--primary); color:#fff; border-radius:8px; padding:12px 28px; font-weight:700; text-decoration:none;">Try Again →</a>
            <a href="cart.php" style="background:var(--bg-card); color:var(--text-primary); border:2px solid var(--border); border-radius:8px; padding:11px 24px; font-weight:600; text-decoration:none;">Back to Cart</a>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
