<?php
// opens the page. include this AFTER auth.php and config/db.php.
// set $page_title before including this if you want a custom title.
if (!isset($conn)) { require_once __DIR__ . '/../config/db.php'; }
require_once __DIR__ . '/helpers.php';
$page_title = isset($page_title) ? $page_title : 'StudentDesk';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> - StudentDesk</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="layout">
