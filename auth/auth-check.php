<?php
session_start();

if (!isset($_SESSION['auth'])) {
    header("Location: auth/login.php");
    exit;
}

if ($_SESSION['auth_role'] !== 'admin') {
    echo "You are not authorized to view this page.";
    exit;
}
?>
