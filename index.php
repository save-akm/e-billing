<?php
require_once 'includes/config.php';

if (isset($_SESSION["username"]) && $_SESSION["password"]) {
    header('Location: ' . APP_URL . '/pages/main.php');
    exit;
} else {
    header('Location: ' . APP_URL . '/pages/login.php');
    exit;
}
?>