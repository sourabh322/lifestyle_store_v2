<?php
require("includes/common.php");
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
    <title>My Cart | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container-xl">
        <h1>🛒 Your Cart</h1>
        <p>Review your selected items before checkout.</p>
    </div>
</div>

<div class="container-xl cart-container">
    <?php
    $sum = 0;
    $item_ids = [];
    $user_id = (int)$_SESSION['user_id'];
    $query = "SELECT items.price AS Price, items.id AS id, items.name AS Name
              FROM user_item
              JOIN items ON user_item.item_id = items.id
              WHERE user_item.user_id = '$user_id' AND user_item.status = 1";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) >= 1):
    ?>
    <div style="display:grid; grid-template-columns:1fr 320px; gap:28px; align-items:start;" class="checkout-row">
        <!-- Cart Items -->
        <div>
            <div class="cart-table">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $sum += $row["Price"];
                        $item_ids[] = $row["id"];
                        echo "<tr>
                            <td style='color:var(--text-muted); font-weight:500;'>{$i}</td>
                            <td style='font-weight:600;'>" . htmlspecialchars($row["Name"]) . "</td>
                            <td style='font-weight:700; color:var(--primary);'>₹" . number_format($row["Price"], 2) . "</td>
                            <td><a href='cart-remove.php?id={$row['id']}' class='btn-danger-custom'>🗑️ Remove</a></td>
                        </tr>";
                        $i++;
                    }
                    ?>
                    <tr class="total-row">
                        <td colspan="2" style="font-weight:700; font-size:1rem;">Total</td>
                        <td style="font-weight:800; font-size:1.1rem; color:var(--primary);">₹<?= number_format($sum, 2) ?></td>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="cart-actions">
                <a href="products.php" class="btn-outline-custom">← Continue Shopping</a>
            </div>
        </div>

        <!-- Summary -->
        <div class="order-summary-card">
            <div class="order-summary-header">📋 Order Summary</div>
            <div class="order-summary-body">
                <div class="order-line">
                    <span>Subtotal</span>
                    <span>₹<?= number_format($sum, 2) ?></span>
                </div>
                <div class="order-line">
                    <span>Delivery</span>
                    <span style="color:var(--success); font-weight:600;">FREE</span>
                </div>
                <div class="order-line order-total">
                    <span>Total</span>
                    <span style="color:var(--primary);">₹<?= number_format($sum, 2) ?></span>
                </div>
                <div style="font-size:.78rem; color:var(--text-muted); margin:12px 0;">
                    ⏰ Estimated delivery: 2–3 business days
                </div>
            </div>
            <a href="checkout.php" class="btn-pay" style="display:flex;">
                🔒 Proceed to Payment
            </a>
        </div>
    </div>
    <?php else: ?>
    <div class="alert-custom alert-info" style="margin:32px 0;">
        <span style="font-size:1.5rem;">🛒</span>
        <div>
            <div style="font-weight:700; margin-bottom:4px;">Your cart is empty</div>
            <a href="products.php" style="color:var(--primary); font-weight:600;">Browse products →</a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
