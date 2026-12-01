<?php
session_start();

if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    header("Location: " . ($_SESSION['role'] === 'admin' ? "admin/index.php" : "user/index.php"));
    exit;
}

header("Location: login.php");
exit;
