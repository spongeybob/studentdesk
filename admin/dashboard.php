<?php
// ADMIN DASHBOARD - how many requests there are per status
require_once '../includes/auth.php';
require_admin();
require_once '../config/db.php';

$counts = ['Pending' => 0, 'In Process' => 0, 'Ready' => 0, 'Released' => 0, 'Rejected' => 0];
$total = 0;

$result = mysqli_query($conn, "SELECT status, COUNT(*) AS c FROM requests GROUP BY status");
while ($row = mysqli_fetch_assoc($result)) {
    $counts[$row['status']] = $row['c'];
    $total += $row['c'];
}

$page_title = 'Dashboard';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">Admin Dashboard</h1>

<div class="cards">
    <div class="card">
        <div class="card-label">Total Requests</div>
        <div class="card-number"><?php echo $total; ?></div>
    </div>
    <?php foreach ($counts as $status => $count): ?>
        <div class="card">
            <div class="card-label"><?php echo $status; ?></div>
            <div class="card-number"><?php echo $count; ?></div>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>
