<?php
require("includes/common.php");
$email    = mysqli_real_escape_string($con, $_POST['e-mail'] ?? '');
$password = MD5(mysqli_real_escape_string($con, $_POST['password'] ?? ''));

$query  = "SELECT id, email, name FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($con, $query);
$num    = mysqli_num_rows($result);

if ($num == 0) {
    header('location: login.php?error=Invalid+email+or+password');
} else {
    $row = mysqli_fetch_array($result);
    $_SESSION['email']   = $row['email'];
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['name']    = $row['name'];
    header('location: products.php');
}
exit;
