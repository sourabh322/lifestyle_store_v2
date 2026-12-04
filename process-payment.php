<?php
require("includes/common.php");

if (!isset($_SESSION['email']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$payment_method = mysqli_real_escape_string($con, $_POST['payment_method'] ?? 'Cash on Delivery');

// Validate a payment method was selected
$allowed_methods = ['UPI', 'Credit Card', 'Debit Card', 'Net Banking', 'Cash on Delivery'];
if (!in_array($payment_method, $allowed_methods)) {
    header('location: checkout.php?error=invalid_method');
    exit;
}

// Fetch cart items for this user
$query = "SELECT items.price AS Price, items.id AS item_id, items.name AS Name
          FROM user_item
          JOIN items ON user_item.item_id = items.id
          WHERE user_item.user_id = '$user_id' AND user_item.status = 1";
$result = mysqli_query($con, $query) or die(mysqli_error($con));

$cart_items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['Price'];
}

if (empty($cart_items)) {
    header('location: cart.php?error=empty_cart');
    exit;
}

// Generate unique Transaction ID
function generateTransactionID(string $method): string {
    $prefix_map = [
        'UPI'             => 'UPI',
        'Credit Card'     => 'CCR',
        'Debit Card'      => 'DCR',
        'Net Banking'     => 'NBK',
        'Cash on Delivery'=> 'COD',
    ];
    $prefix = $prefix_map[$method] ?? 'TXN';
    $timestamp = strtoupper(base_convert((string)time(), 10, 36));
    $random    = strtoupper(bin2hex(random_bytes(5)));
    return $prefix . $timestamp . $random;
}

// Generate Invoice Number  (INV-YYYYMMDD-XXXXXX)
function generateInvoiceNumber(): string {
    return 'INV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

$transaction_id  = generateTransactionID($payment_method);
$invoice_number  = generateInvoiceNumber();
$payment_status  = ($payment_method === 'Cash on Delivery') ? 'Pending' : 'Paid';

// Begin DB transaction
mysqli_begin_transaction($con);

try {
    // Ensure orders table exists
    mysqli_query($con, "CREATE TABLE IF NOT EXISTS `orders` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `invoice_number` VARCHAR(30) NOT NULL,
        `user_id` INT(11) NOT NULL,
        `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `payment_method` VARCHAR(50) NOT NULL,
        `transaction_id` VARCHAR(64) NOT NULL,
        `payment_status` ENUM('Paid','Pending','Failed') NOT NULL DEFAULT 'Pending',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `invoice_number` (`invoice_number`),
        UNIQUE KEY `transaction_id` (`transaction_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Ensure order_items table exists
    mysqli_query($con, "CREATE TABLE IF NOT EXISTS `order_items` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `order_id` INT(11) NOT NULL,
        `item_id` INT(11) NOT NULL,
        `item_name` VARCHAR(255) NOT NULL,
        `price` DECIMAL(10,2) NOT NULL,
        `quantity` INT(11) NOT NULL DEFAULT 1,
        PRIMARY KEY (`id`),
        KEY `order_id` (`order_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Insert order
    $stmt = mysqli_prepare($con, "INSERT INTO orders (invoice_number, user_id, total, payment_method, transaction_id, payment_status) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sidsss', $invoice_number, $user_id, $total, $payment_method, $transaction_id, $payment_status);
    mysqli_stmt_execute($stmt) or throw new Exception(mysqli_stmt_error($stmt));
    $order_id = mysqli_insert_id($con);
    mysqli_stmt_close($stmt);

    // Insert each order item
    $stmt2 = mysqli_prepare($con, "INSERT INTO order_items (order_id, item_id, item_name, price, quantity) VALUES (?, ?, ?, ?, 1)");
    foreach ($cart_items as $item) {
        $iid  = (int)$item['item_id'];
        $iname = $item['Name'];
        $iprice = (float)$item['Price'];
        mysqli_stmt_bind_param($stmt2, 'iisd', $order_id, $iid, $iname, $iprice);
        mysqli_stmt_execute($stmt2) or throw new Exception(mysqli_stmt_error($stmt2));
    }
    mysqli_stmt_close($stmt2);

    // Update user_item status to Confirmed (2)
    $item_ids = array_map(fn($i) => (int)$i['item_id'], $cart_items);
    $ids_sql  = implode(',', $item_ids);
    mysqli_query($con, "UPDATE user_item SET status = 2 WHERE user_id = $user_id AND item_id IN ($ids_sql) AND status = 1")
        or throw new Exception(mysqli_error($con));

    mysqli_commit($con);

    // Redirect to payment success
    header("location: payment-success.php?order_id=$order_id");
    exit;

} catch (Exception $e) {
    mysqli_rollback($con);
    error_log("Payment processing error: " . $e->getMessage());
    header('location: checkout.php?error=processing_failed');
    exit;
}
