<?php
require("includes/common.php");
if (!isset($_SESSION['email'])) { header('location: login.php'); exit; }

$old_pass  = MD5(mysqli_real_escape_string($con, $_POST['old-password'] ?? ''));
$new_pass  = MD5(mysqli_real_escape_string($con, $_POST['password'] ?? ''));
$new_pass1 = MD5(mysqli_real_escape_string($con, $_POST['password1'] ?? ''));

$query  = "SELECT password FROM users WHERE email='" . mysqli_real_escape_string($con, $_SESSION['email']) . "'";
$result = mysqli_query($con, $query);
$row    = mysqli_fetch_assoc($result);

if ($new_pass !== $new_pass1) {
    header('location: settings.php?error=Passwords+do+not+match');
} elseif ($old_pass !== $row['password']) {
    header('location: settings.php?error=Current+password+is+incorrect');
} else {
    $q = "UPDATE users SET password='$new_pass' WHERE email='" . mysqli_real_escape_string($con, $_SESSION['email']) . "'";
    mysqli_query($con, $q) or die(mysqli_error($con));
    header('location: settings.php?success=Password+updated+successfully');
}
exit;
