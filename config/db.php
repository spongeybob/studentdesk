<?php
// database connection - this gives every page the $conn variable
// default XAMPP settings: user root, no password
$conn = mysqli_connect("localhost", "root", "", "studentdesk");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
