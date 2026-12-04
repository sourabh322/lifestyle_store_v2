<?php
require("includes/common.php");
if (!isset($_SESSION['email'])) { header('location: login.php'); exit; }

$order_id = (int)($_GET['order_id'] ?? 0);
$user_id  = (int)$_SESSION['user_id'];
if ($order_id === 0) { header('location: products.php'); exit; }

$stmt = mysqli_prepare($con,
    "SELECT o.*, u.name AS customer_name, u.email AS cust_email, u.contact, u.city, u.address
     FROM orders o JOIN users u ON o.user_id = u.id
     WHERE o.id = ? AND o.user_id = ?");
mysqli_stmt_bind_param($stmt, 'ii', $order_id, $user_id);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$order) { header('location: products.php'); exit; }

$stmt2 = mysqli_prepare($con, "SELECT * FROM order_items WHERE order_id = ?");
mysqli_stmt_bind_param($stmt2, 'i', $order_id);
mysqli_stmt_execute($stmt2);
$items_result = mysqli_stmt_get_result($stmt2);
$order_items = [];
while ($row = mysqli_fetch_assoc($items_result)) $order_items[] = $row;
mysqli_stmt_close($stmt2);

$method_icons = ['UPI'=>'📱','Credit Card'=>'💳','Debit Card'=>'💰','Net Banking'=>'🏦','Cash on Delivery'=>'💵'];
$icon = $method_icons[$order['payment_method']] ?? '💳';
$is_cod = $order['payment_method'] === 'Cash on Delivery';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $is_cod ? 'Order Placed' : 'Payment Successful' ?> | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div style="min-height:calc(100vh - var(--nav-height)); background:var(--bg); padding:48px 16px 80px; display:flex; align-items:flex-start; justify-content:center;">
    <div style="max-width:680px; width:100%;">

        <!-- Success Banner -->
        <div style="background:<?= $is_cod ? 'linear-gradient(135deg,#d97706,#b45309)' : 'linear-gradient(135deg,#059669,#047857)' ?>; color:#fff; border-radius:var(--radius-lg); padding:40px; text-align:center; margin-bottom:24px; box-shadow:var(--shadow-lg);" class="animate-up">
            <div style="font-size:3.5rem; margin-bottom:12px;"><?= $is_cod ? '📦' : '✅' ?></div>
            <h1 style="color:#fff; font-size:1.8rem; margin-bottom:8px;">
                <?= $is_cod ? 'Order Placed Successfully!' : 'Payment Successful!' ?>
            </h1>
            <p style="opacity:.85; margin:0; font-size:.95rem;">
                <?= $is_cod ? 'Your order is confirmed. Pay when your items arrive.' : 'Thank you! Your payment has been processed.' ?>
            </p>
            <div style="font-size:2.2rem; font-weight:800; margin-top:16px;">₹<?= number_format($order['total'], 2) ?></div>
        </div>

        <!-- Order Details Card -->
        <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); overflow:hidden; margin-bottom:20px; box-shadow:var(--shadow-sm);" class="animate-up animate-up-d1">
            <div style="padding:16px 20px; background:var(--bg); border-bottom:1px solid var(--border); font-weight:700; display:flex; align-items:center; gap:8px;">
                📋 Order Details
            </div>
            <div style="padding:0 20px;">
                <?php
                $details = [
                    ['Order ID',          '#'.$order['id']],
                    ['Invoice',           $order['invoice_number']],
                    ['Date',              date('d M Y, h:i A', strtotime($order['created_at']))],
                    ['Payment Method',    $icon.' '.$order['payment_method']],
                    ['Transaction ID',    $order['transaction_id']],
                    ['Status',            $order['payment_status']],
                    ['Delivery Address',  $order['address'].', '.$order['city']],
                ];
                foreach ($details as $d):
                ?>
                <div style="display:flex; justify-content:space-between; align-items:center; padding:13px 0; border-bottom:1px solid var(--border); gap:16px;">
                    <span style="font-size:.85rem; color:var(--text-muted);"><?= $d[0] ?></span>
                    <span style="font-weight:600; font-size:.88rem; text-align:right; word-break:break-all; max-width:65%;
                        <?= $d[0]==='Transaction ID' ? 'font-family:monospace; font-size:.78rem; color:var(--text-secondary);' : '' ?>">
                        <?php if ($d[0]==='Status'): ?>
                            <?php if ($order['payment_status']==='Paid'): ?>
                                <span class="badge-paid">✅ Paid</span>
                            <?php elseif ($order['payment_status']==='Pending'): ?>
                                <span class="badge-pending">⏳ Pending (COD)</span>
                            <?php else: ?>
                                <span class="badge-failed">❌ Failed</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <?= htmlspecialchars($d[1]) ?>
                        <?php endif; ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Items Ordered -->
        <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); overflow:hidden; margin-bottom:24px; box-shadow:var(--shadow-sm);" class="animate-up animate-up-d2">
            <div style="padding:16px 20px; background:var(--bg); border-bottom:1px solid var(--border); font-weight:700; display:flex; align-items:center; gap:8px;">
                🛍️ Items Ordered (<?= count($order_items) ?>)
            </div>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:var(--bg);">
                        <th style="padding:10px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.7px; color:var(--text-secondary); border-bottom:1px solid var(--border); text-align:left;">#</th>
                        <th style="padding:10px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.7px; color:var(--text-secondary); border-bottom:1px solid var(--border); text-align:left;">Product</th>
                        <th style="padding:10px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.7px; color:var(--text-secondary); border-bottom:1px solid var(--border); text-align:right;">Price</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($order_items as $i => $item): ?>
                <tr>
                    <td style="padding:13px 20px; border-bottom:1px solid var(--border); color:var(--text-muted); font-size:.85rem;"><?= $i+1 ?></td>
                    <td style="padding:13px 20px; border-bottom:1px solid var(--border); font-weight:600; font-size:.9rem;"><?= htmlspecialchars($item['item_name']) ?></td>
                    <td style="padding:13px 20px; border-bottom:1px solid var(--border); font-weight:700; color:var(--primary); text-align:right;">₹<?= number_format($item['price'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr style="background:var(--primary-light);">
                    <td colspan="2" style="padding:14px 20px; font-weight:700; color:var(--primary); font-size:1rem;">Total</td>
                    <td style="padding:14px 20px; font-weight:800; color:var(--primary); font-size:1.1rem; text-align:right;">₹<?= number_format($order['total'], 2) ?></td>
                </tr>
                </tbody>
            </table>
        </div>

        <!-- Action Buttons -->
        <div style="display:flex; gap:12px; flex-wrap:wrap;" class="animate-up animate-up-d3">
            <a href="invoice.php?order_id=<?= $order['id'] ?>" target="_blank"
               style="flex:1; min-width:160px; background:var(--primary); color:#fff; border:none; border-radius:8px; padding:13px 20px; font-weight:700; text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center; gap:8px; transition:all .25s;">
               🖨️ Download Invoice
            </a>
            <a href="orderhistory.php"
               style="flex:1; min-width:140px; background:var(--bg-card); color:var(--text-primary); border:2px solid var(--border); border-radius:8px; padding:12px 20px; font-weight:600; text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center; gap:8px;">
               📦 My Orders
            </a>
            <a href="products.php"
               style="flex:1; min-width:140px; background:var(--bg-card); color:var(--text-primary); border:2px solid var(--border); border-radius:8px; padding:12px 20px; font-weight:600; text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center; gap:8px;">
               🛍️ Shop More
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
setTimeout(() => showToast('<?= $is_cod ? "Order Confirmed! 📦" : "Payment Successful! ✅" ?>', '<?= $is_cod ? "We'll deliver soon." : "Thank you for shopping with us." ?>', 'success', 5000), 600);
</script>
</body>
</html>
