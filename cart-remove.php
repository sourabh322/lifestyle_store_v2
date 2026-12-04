<?php
require("includes/common.php");
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    if (!isset($_SESSION['user_id'])) { header('location: login.php'); exit; }
    $item_id = (int)$_GET['id'];
    $user_id = (int)$_SESSION['user_id'];
    mysqli_query($con, "DELETE FROM user_item WHERE item_id=$item_id AND user_id=$user_id AND status=1")
        or die(mysqli_error($con));
}
header('location: cart.php');
exit;
