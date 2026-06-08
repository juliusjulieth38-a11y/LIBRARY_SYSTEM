<?php
include_once __DIR__ . "/session_config.php";

session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
    header("Location: /library_system/auth/login.php");
    exit();
}
?>
