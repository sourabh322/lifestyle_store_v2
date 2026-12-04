<?php
require("includes/common.php");
if (!isset($_SESSION['email'])) {
    header('location: login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$query = "SELECT items.price AS Price, items.id AS id, items.name AS Name
          FROM user_item
          JOIN items ON user_item.item_id = items.id
          WHERE user_item.user_id = '$user_id' AND user_item.status = 1";
$result = mysqli_query($con, $query);
$cart_items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['Price'];
}
if (empty($cart_items)) {
    header('location: cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container-xl">
        <h1>🔒 Secure Checkout</h1>
        <p>Your payment is encrypted and secure.</p>
    </div>
</div>

<div class="container-xl" style="padding-bottom:60px;">
    <div style="display:grid; grid-template-columns:1fr 360px; gap:28px; align-items:start;" class="checkout-row">

        <!-- Payment Form -->
        <div>
            <div class="checkout-card">
                <h4>💳 Select Payment Method</h4>

                <form action="process-payment.php" method="POST" id="paymentForm">
                    <!-- UPI -->
                    <div class="payment-method-item" onclick="selectMethod(event,'upi')">
                        <input type="radio" name="payment_method" value="UPI" id="pm_upi">
                        <div class="pm-icon">📱</div>
                        <div>
                            <div class="pm-label">UPI</div>
                            <div class="pm-desc">Google Pay, PhonePe, Paytm</div>
                        </div>
                    </div>
                    <div class="pm-fields" id="upi_fields">
                        <label style="font-size:.85rem; font-weight:600; color:var(--text-secondary);">UPI ID</label>
                        <input type="text" name="upi_id" class="form-control-custom" style="margin-top:6px;" placeholder="yourname@upi">
                    </div>

                    <!-- Credit Card -->
                    <div class="payment-method-item" onclick="selectMethod(event,'credit')">
                        <input type="radio" name="payment_method" value="Credit Card" id="pm_credit">
                        <div class="pm-icon">💳</div>
                        <div>
                            <div class="pm-label">Credit Card</div>
                            <div class="pm-desc">Visa, MasterCard, Amex</div>
                        </div>
                    </div>
                    <div class="pm-fields" id="credit_fields">
                        <input type="text" name="credit_card_number" class="form-control-custom card-num" placeholder="1234 5678 9012 3456" maxlength="19" style="margin-top:6px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:12px;">
                            <div>
                                <label style="font-size:.82rem; font-weight:600; color:var(--text-secondary);">Expiry (MM/YY)</label>
                                <input type="text" name="credit_expiry" class="form-control-custom expiry-inp" placeholder="MM/YY" maxlength="5" style="margin-top:4px;">
                            </div>
                            <div>
                                <label style="font-size:.82rem; font-weight:600; color:var(--text-secondary);">CVV</label>
                                <input type="password" name="credit_cvv" class="form-control-custom" placeholder="•••" maxlength="4" style="margin-top:4px;">
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <label style="font-size:.82rem; font-weight:600; color:var(--text-secondary);">Cardholder Name</label>
                            <input type="text" name="credit_name" class="form-control-custom" placeholder="Name on card" style="margin-top:4px;">
                        </div>
                    </div>

                    <!-- Debit Card -->
                    <div class="payment-method-item" onclick="selectMethod(event,'debit')">
                        <input type="radio" name="payment_method" value="Debit Card" id="pm_debit">
                        <div class="pm-icon">💰</div>
                        <div>
                            <div class="pm-label">Debit Card</div>
                            <div class="pm-desc">All major bank debit cards</div>
                        </div>
                    </div>
                    <div class="pm-fields" id="debit_fields">
                        <input type="text" name="debit_card_number" class="form-control-custom card-num" placeholder="1234 5678 9012 3456" maxlength="19" style="margin-top:6px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:12px;">
                            <div>
                                <label style="font-size:.82rem; font-weight:600; color:var(--text-secondary);">Expiry (MM/YY)</label>
                                <input type="text" name="debit_expiry" class="form-control-custom expiry-inp" placeholder="MM/YY" maxlength="5" style="margin-top:4px;">
                            </div>
                            <div>
                                <label style="font-size:.82rem; font-weight:600; color:var(--text-secondary);">CVV</label>
                                <input type="password" name="debit_cvv" class="form-control-custom" placeholder="•••" maxlength="4" style="margin-top:4px;">
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <label style="font-size:.82rem; font-weight:600; color:var(--text-secondary);">Cardholder Name</label>
                            <input type="text" name="debit_name" class="form-control-custom" placeholder="Name on card" style="margin-top:4px;">
                        </div>
                    </div>

                    <!-- Net Banking -->
                    <div class="payment-method-item" onclick="selectMethod(event,'netbanking')">
                        <input type="radio" name="payment_method" value="Net Banking" id="pm_netbanking">
                        <div class="pm-icon">🏦</div>
                        <div>
                            <div class="pm-label">Net Banking</div>
                            <div class="pm-desc">All major banks supported</div>
                        </div>
                    </div>
                    <div class="pm-fields" id="netbanking_fields">
                        <label style="font-size:.85rem; font-weight:600; color:var(--text-secondary);">Select Bank</label>
                        <select name="bank_name" class="form-control-custom" style="margin-top:6px;">
                            <option value="">— Select Bank —</option>
                            <option>State Bank of India (SBI)</option>
                            <option>HDFC Bank</option>
                            <option>ICICI Bank</option>
                            <option>Axis Bank</option>
                            <option>Kotak Mahindra Bank</option>
                            <option>Punjab National Bank</option>
                            <option>Bank of Baroda</option>
                            <option>Canara Bank</option>
                            <option>Yes Bank</option>
                            <option>IndusInd Bank</option>
                        </select>
                    </div>

                    <!-- COD -->
                    <div class="payment-method-item" onclick="selectMethod(event,'cod')">
                        <input type="radio" name="payment_method" value="Cash on Delivery" id="pm_cod">
                        <div class="pm-icon">💵</div>
                        <div>
                            <div class="pm-label">Cash on Delivery</div>
                            <div class="pm-desc">Pay when your order arrives</div>
                        </div>
                    </div>

                    <div style="margin-top:16px; font-size:.82rem; color:var(--success); display:flex; align-items:center; gap:6px;">
                        🔒 100% Secure Demo Payment Gateway
                    </div>
                </form>
            </div>
        </div>

        <!-- Order Summary sticky -->
        <div>
            <div class="order-summary-card">
                <div class="order-summary-header">📋 Order Summary</div>
                <div class="order-summary-body">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="order-line">
                        <span style="max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            <?= htmlspecialchars($item['Name']) ?>
                        </span>
                        <span>₹<?= number_format($item['Price'], 2) ?></span>
                    </div>
                    <?php endforeach; ?>
                    <div class="order-line">
                        <span>Delivery</span>
                        <span style="color:var(--success); font-weight:600;">FREE</span>
                    </div>
                    <div class="order-line order-total">
                        <span>Total</span>
                        <span style="color:var(--primary);">₹<?= number_format($total, 2) ?></span>
                    </div>
                </div>
                <button type="submit" form="paymentForm" class="btn-pay" id="payBtn" disabled>
                    🔒 Pay ₹<?= number_format($total, 2) ?> Securely
                </button>
            </div>

            <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:16px; margin-top:16px; font-size:.82rem; color:var(--text-secondary);">
                <div style="font-weight:700; margin-bottom:8px; color:var(--text-primary);">🛡️ Safe & Secure</div>
                <p style="margin:0;">Your payment data is demo-only and never stored. All transactions are simulated.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function selectMethod(event, method) {
    document.querySelectorAll('.pm-fields').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.payment-method-item').forEach(el => el.classList.remove('selected'));
    event.currentTarget.classList.add('selected');

    const map = {upi:'pm_upi',credit:'pm_credit',debit:'pm_debit',netbanking:'pm_netbanking',cod:'pm_cod'};
    document.getElementById(map[method]).checked = true;

    const fieldMap = {upi:'upi_fields',credit:'credit_fields',debit:'debit_fields',netbanking:'netbanking_fields'};
    if (fieldMap[method]) document.getElementById(fieldMap[method]).style.display = 'block';

    document.getElementById('payBtn').disabled = false;
}

// Card number formatting
document.querySelectorAll('.card-num').forEach(inp => {
    inp.addEventListener('input', function(){
        let v = this.value.replace(/\D/g,'').substring(0,16);
        this.value = v.replace(/(.{4})/g,'$1 ').trim();
    });
});
document.querySelectorAll('.expiry-inp').forEach(inp => {
    inp.addEventListener('input', function(){
        let v = this.value.replace(/\D/g,'');
        if (v.length >= 2) v = v.substring(0,2) + '/' + v.substring(2,4);
        this.value = v;
    });
});
</script>
</body>
</html>
