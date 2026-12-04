<?php
require("includes/common.php");
if (!isset($_SESSION['email'])) { header('location: login.php'); exit; }
// Legacy order confirm — redirect to checkout
header('location: checkout.php');
exit;
