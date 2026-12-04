<?php
require("includes/common.php");
if (!isset($_SESSION['email'])) {
    header('location: login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Orders | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container-xl">
        <h1>📦 My Orders</h1>
        <p>Track and manage your purchases.</p>
    </div>
</div>

<div class="container-xl" style="padding-bottom:60px;">

    <?php
    // New orders from payment system
    $stmt = mysqli_prepare($con,
        "SELECT id, invoice_number, total, payment_method, transaction_id, payment_status, created_at
         FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $orders_result = mysqli_stmt_get_result($stmt);
    $orders = [];
    while ($row = mysqli_fetch_assoc($orders_result)) $orders[] = $row;
    mysqli_stmt_close($stmt);

    if (!empty($orders)):
    ?>
    <h4 style="font-size:1rem; font-weight:700; color:var(--text-secondary); text-transform:uppercase; letter-spacing:.8px; margin-bottom:16px;">
        Recent Orders
    </h4>
    <div class="orders-table-wrap" style="margin-bottom:32px; overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Invoice</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Transaction ID</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $ord): ?>
                <tr>
                    <td style="font-weight:600;">#<?= $ord['id'] ?></td>
                    <td style="font-family:monospace; font-size:.82rem;"><?= htmlspecialchars($ord['invoice_number']) ?></td>
                    <td><?= date('d M Y', strtotime($ord['created_at'])) ?></td>
                    <td style="font-weight:700; color:var(--primary);">₹<?= number_format($ord['total'], 2) ?></td>
                    <td><?= htmlspecialchars($ord['payment_method']) ?></td>
                    <td style="font-family:monospace; font-size:.75rem; color:var(--text-muted);"><?= htmlspecialchars(substr($ord['transaction_id'],0,20)) ?>…</td>
                    <td>
                        <?php if ($ord['payment_status'] === 'Paid'): ?>
                            <span class="badge-paid">✅ Paid</span>
                        <?php elseif ($ord['payment_status'] === 'Failed'): ?>
                            <span class="badge-failed">❌ Failed</span>
                        <?php else: ?>
                            <span class="badge-pending">⏳ <?= $ord['payment_status'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="white-space:nowrap;">
                        <a href="payment-success.php?order_id=<?= $ord['id'] ?>" class="btn-outline-custom" style="padding:5px 10px; font-size:.78rem;">View</a>
                        <a href="invoice.php?order_id=<?= $ord['id'] ?>" class="btn-primary-custom" style="padding:5px 10px; font-size:.78rem; display:inline-flex; width:auto; margin-left:4px;" target="_blank">Invoice</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <?php
    // Legacy cart orders
    $query = "SELECT items.price AS Price, items.id AS id, items.name AS Name, user_item.date_time AS OrderDate
              FROM user_item
              JOIN items ON user_item.item_id = items.id
              WHERE user_item.user_id = '$user_id' AND user_item.status = 2
              ORDER BY user_item.date_time DESC";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) >= 1):
    ?>
    <h4 style="font-size:1rem; font-weight:700; color:var(--text-secondary); text-transform:uppercase; letter-spacing:.8px; margin-bottom:16px;">
        Confirmed Items
    </h4>
    <div class="orders-table-wrap" style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $total_all = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $total_all += $row['Price'];
                echo "<tr>
                    <td style='font-weight:600;'>" . htmlspecialchars($row['Name']) . "</td>
                    <td style='font-weight:700; color:var(--primary);'>₹" . number_format($row['Price'], 2) . "</td>
                    <td style='color:var(--text-secondary); font-size:.85rem;'>" . $row['OrderDate'] . "</td>
                </tr>";
            }
            echo "<tr style='background:var(--primary-light);'>
                <td style='font-weight:700; color:var(--primary);'>Total Spent</td>
                <td style='font-weight:800; color:var(--primary); font-size:1.05rem;'>₹" . number_format($total_all, 2) . "</td>
                <td></td>
            </tr>";
            ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="alert-custom alert-info">
        <span style="font-size:1.5rem;">📭</span>
        <div>
            <div style="font-weight:700; margin-bottom:4px;">No orders yet</div>
            <a href="products.php" style="color:var(--primary); font-weight:600;">Start shopping →</a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
