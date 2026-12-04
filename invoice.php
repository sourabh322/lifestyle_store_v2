<?php
require("includes/common.php");
if (!isset($_SESSION['email'])) { header('location: login.php'); exit; }

$order_id = (int)($_GET['order_id'] ?? 0);
$user_id  = (int)$_SESSION['user_id'];
if ($order_id === 0) { header('location: orderhistory.php'); exit; }

$stmt = mysqli_prepare($con,
    "SELECT o.*, u.name AS customer_name, u.email AS cust_email, u.contact, u.city, u.address
     FROM orders o JOIN users u ON o.user_id = u.id
     WHERE o.id = ? AND o.user_id = ?");
mysqli_stmt_bind_param($stmt, 'ii', $order_id, $user_id);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$order) { die('<p style="font-family:sans-serif;padding:40px;color:#666;">Invoice not found or access denied. <a href="orderhistory.php">Go back</a></p>'); }

$stmt2 = mysqli_prepare($con, "SELECT * FROM order_items WHERE order_id = ?");
mysqli_stmt_bind_param($stmt2, 'i', $order_id);
mysqli_stmt_execute($stmt2);
$items_res   = mysqli_stmt_get_result($stmt2);
$order_items = [];
while ($row = mysqli_fetch_assoc($items_res)) $order_items[] = $row;
mysqli_stmt_close($stmt2);

$subtotal    = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $order_items));
$tax_amount  = 0;
$grand_total = $subtotal + $tax_amount;
$order_date  = date('d M Y', strtotime($order['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice <?= htmlspecialchars($order['invoice_number']) ?> | Lifestyle Store</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; font-size:13px; color:#1e293b; background:#f1f5f9; }
        .invoice-wrap { max-width:800px; margin:30px auto 60px; background:#fff; box-shadow:0 4px 32px rgba(0,0,0,.12); border-radius:12px; overflow:hidden; }

        /* Header */
        .inv-header { background:linear-gradient(135deg,#1e40af,#2563eb); color:#fff; padding:36px 40px; display:flex; justify-content:space-between; align-items:flex-start; }
        .inv-brand { font-size:1.7rem; font-weight:800; letter-spacing:-0.5px; }
        .inv-brand span { color:#fbbf24; }
        .inv-tagline { font-size:.78rem; opacity:.7; margin-top:4px; }
        .inv-label { text-align:right; }
        .inv-label .word { font-size:1.6rem; font-weight:300; letter-spacing:4px; text-transform:uppercase; }
        .inv-label .num { font-size:.82rem; opacity:.8; margin-top:6px; font-family:monospace; }

        /* Status ribbon */
        .inv-status { padding:10px 40px; display:flex; justify-content:space-between; align-items:center; font-size:.82rem; }
        .inv-status.paid    { background:#d1fae5; color:#065f46; }
        .inv-status.pending { background:#fef3c7; color:#92400e; }
        .inv-status.failed  { background:#fee2e2; color:#991b1b; }
        .status-dot { width:8px; height:8px; border-radius:50%; background:currentColor; display:inline-block; margin-right:6px; }

        /* Body */
        .inv-body { padding:32px 40px; }
        .inv-addresses { display:flex; justify-content:space-between; margin-bottom:28px; gap:24px; }
        .inv-addr-box { flex:1; }
        .inv-addr-box h4 { font-size:.7rem; text-transform:uppercase; letter-spacing:1.5px; color:#64748b; border-bottom:2px solid #2563eb; padding-bottom:6px; margin-bottom:10px; }
        .inv-addr-box p { line-height:1.75; font-size:.88rem; color:#334155; }

        /* Payment detail bar */
        .inv-pm { background:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #2563eb; border-radius:0 8px 8px 0; padding:14px 20px; margin-bottom:24px; display:flex; flex-wrap:wrap; gap:20px; }
        .inv-pm-item .lbl { font-size:.7rem; text-transform:uppercase; letter-spacing:1px; color:#64748b; }
        .inv-pm-item .val { font-size:.88rem; font-weight:700; color:#1e40af; margin-top:2px; word-break:break-all; }

        /* Items table */
        table.inv-items { width:100%; border-collapse:collapse; margin-bottom:20px; }
        table.inv-items thead { background:#1e40af; color:#fff; }
        table.inv-items thead th { padding:11px 14px; font-size:.78rem; font-weight:600; text-align:left; }
        table.inv-items thead th:last-child { text-align:right; }
        table.inv-items tbody tr:nth-child(even) { background:#f8fafc; }
        table.inv-items tbody td { padding:11px 14px; border-bottom:1px solid #e2e8f0; font-size:.88rem; color:#334155; }
        table.inv-items tbody td:last-child { text-align:right; font-weight:600; }
        table.inv-items tfoot td { padding:11px 14px; font-weight:700; }
        .subtotal-row { border-top:1px solid #e2e8f0; }
        .total-row { background:#dbeafe; color:#1e40af; font-size:1rem; }
        .total-row td { border-radius:0; }

        /* Footer */
        .inv-footer { background:#f8fafc; border-top:1px solid #e2e8f0; padding:20px 40px; display:flex; justify-content:space-between; align-items:center; font-size:.78rem; color:#94a3b8; }

        /* Print button (hidden on print) */
        .print-bar { text-align:center; padding:20px; background:#f8fafc; }
        .print-btn { background:#2563eb; color:#fff; border:none; border-radius:8px; padding:12px 32px; font-size:.95rem; font-weight:700; cursor:pointer; margin:0 6px; }
        .back-btn  { background:#fff; color:#334155; border:2px solid #e2e8f0; border-radius:8px; padding:11px 24px; font-size:.9rem; font-weight:600; cursor:pointer; margin:0 6px; text-decoration:none; display:inline-block; }
        @media print {
            body { background:#fff; }
            .print-bar { display:none; }
            .invoice-wrap { margin:0; box-shadow:none; border-radius:0; }
        }
        @media(max-width:600px){
            .inv-header { flex-direction:column; gap:16px; }
            .inv-label { text-align:left; }
            .inv-addresses { flex-direction:column; }
            .inv-pm { flex-direction:column; gap:12px; }
        }
    </style>
</head>
<body>

<div class="invoice-wrap">
    <!-- Print bar -->
    <div class="print-bar">
        <button class="print-btn" onclick="window.print()">🖨️ Print / Save PDF</button>
        <a href="orderhistory.php" class="back-btn">← Back to Orders</a>
    </div>

    <!-- Header -->
    <div class="inv-header">
        <div>
            <div class="inv-brand">🛍️ Lifestyle<span>.</span></div>
            <div class="inv-tagline">Premium Cameras, Watches & Fashion</div>
            <div style="font-size:.75rem; margin-top:16px; opacity:.7;">
                Bengaluru, India — 560011<br>
                support@lifestylestore.com · +91 9302385479
            </div>
        </div>
        <div class="inv-label">
            <div class="word">Invoice</div>
            <div class="num"><?= htmlspecialchars($order['invoice_number']) ?></div>
            <div style="font-size:.75rem; opacity:.7; margin-top:8px;">
                Date: <?= $order_date ?><br>
                Order #<?= $order['id'] ?>
            </div>
        </div>
    </div>

    <!-- Status ribbon -->
    <?php
    $ps = $order['payment_status'];
    $sc = $ps === 'Paid' ? 'paid' : ($ps === 'Failed' ? 'failed' : 'pending');
    $si = $ps === 'Paid' ? '✅' : ($ps === 'Failed' ? '❌' : '⏳');
    ?>
    <div class="inv-status <?= $sc ?>">
        <span><span class="status-dot"></span> Payment Status: <strong><?= $si ?> <?= $ps ?></strong></span>
        <span>Method: <?= htmlspecialchars($order['payment_method']) ?></span>
    </div>

    <div class="inv-body">

        <!-- Addresses -->
        <div class="inv-addresses">
            <div class="inv-addr-box">
                <h4>From</h4>
                <p><strong>Lifestyle Store</strong><br>
                Bengaluru, India — 560011<br>
                support@lifestylestore.com<br>
                +91 9302385479</p>
            </div>
            <div class="inv-addr-box">
                <h4>Bill To</h4>
                <p><strong><?= htmlspecialchars($order['customer_name']) ?></strong><br>
                <?= htmlspecialchars($order['address']) ?><br>
                <?= htmlspecialchars($order['city']) ?><br>
                <?= htmlspecialchars($order['cust_email']) ?><br>
                <?= htmlspecialchars($order['contact']) ?></p>
            </div>
        </div>

        <!-- Payment details bar -->
        <div class="inv-pm">
            <?php
            $pmd = [
                ['Invoice #',       $order['invoice_number']],
                ['Transaction ID',  $order['transaction_id']],
                ['Payment Method',  $order['payment_method']],
                ['Order Date',      $order_date],
            ];
            foreach ($pmd as $pd):
            ?>
            <div class="inv-pm-item">
                <div class="lbl"><?= $pd[0] ?></div>
                <div class="val"><?= htmlspecialchars($pd[1]) ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Items table -->
        <table class="inv-items">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($order_items as $i => $item): ?>
            <tr>
                <td style="color:#94a3b8;"><?= $i+1 ?></td>
                <td style="font-weight:600;"><?= htmlspecialchars($item['item_name']) ?></td>
                <td><?= (int)$item['quantity'] ?></td>
                <td>₹<?= number_format($item['price'], 2) ?></td>
                <td>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="subtotal-row">
                    <td colspan="4" style="text-align:right; color:#64748b;">Subtotal</td>
                    <td>₹<?= number_format($subtotal, 2) ?></td>
                </tr>
                <tr>
                    <td colspan="4" style="text-align:right; color:#64748b;">Delivery</td>
                    <td style="color:#10b981; font-weight:700;">FREE</td>
                </tr>
                <tr>
                    <td colspan="4" style="text-align:right; color:#64748b;">Tax (GST)</td>
                    <td>₹<?= number_format($tax_amount, 2) ?></td>
                </tr>
                <tr class="total-row">
                    <td colspan="4" style="text-align:right;">TOTAL</td>
                    <td>₹<?= number_format($grand_total, 2) ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- Notes -->
        <div style="background:#f8fafc; border-radius:8px; padding:16px 20px; font-size:.82rem; color:#64748b; line-height:1.7;">
            <strong style="color:#334155;">📌 Notes:</strong> This is a computer-generated invoice and does not require a physical signature.
            For any queries regarding this invoice, contact us at support@lifestylestore.com within 7 days of purchase.
        </div>
    </div>

    <!-- Footer -->
    <div class="inv-footer">
        <span>© <?= date('Y') ?> Lifestyle Store. All rights reserved.</span>
        <span>Thank you for your business! 🙏</span>
    </div>
</div>

</body>
</html>
