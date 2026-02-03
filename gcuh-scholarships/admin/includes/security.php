<?php
session_start();
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_username'] = "Admin";

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
?>