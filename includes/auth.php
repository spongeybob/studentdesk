<?php
// session and access control - include this at the very top of a protected page
session_start();

// any logged-in user
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit;
    }
}

// admin only
function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: ../login.php");
        exit;
    }
}
?>
