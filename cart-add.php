<?php
// Alias for root-level cart-add calls
require("includes/common.php");
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    if (!isset($_SESSION['user_id'])) { header('location: login.php'); exit; }
    $item_id = (int)$_GET['id'];
    $user_id = (int)$_SESSION['user_id'];
    $check = mysqli_query($con, "SELECT id FROM user_item WHERE user_id=$user_id AND item_id=$item_id AND status=1");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($con, "INSERT INTO user_item (user_id, item_id, status) VALUES ($user_id, $item_id, 1)")
            or die(mysqli_error($con));
    }
}
header('location: products.php');
exit;
