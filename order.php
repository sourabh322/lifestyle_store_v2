<?php
require("includes/common.php");
if (!isset($_SESSION['email'])) { header('location: login.php'); exit; }
header('location: orderhistory.php');
exit;
