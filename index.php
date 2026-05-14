<?php
require_once 'includes/auth_functions.php';

if (isLoggedIn()) {
    header("Location: pages/dashboard.php");
    exit();
} else {
    header("Location: pages/login.php");
    exit();
}
?>