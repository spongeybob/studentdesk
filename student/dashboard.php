<?php
require_once '../includes/auth.php';
require_login();

require_once '../config/db.php';
// start every status at zero, so a status with no request still shows 0 
// instead of being missing form the dashboard

$counts = [
    'Pending' => 0,
    'In Process' => 0,
    'Ready' => 0,
    'Released' => 0,
    'Rejected' => 0
];

$sql = "SELECT status, COUNT(*) AS c
        FROM requests
        WHERE user_id = ?
        GROUP BY status";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();

while ($row = mysqli_fetch_assoc($res)) {
    $counts[$row['status']] = $row['c'];
}

$page_title = 'Dashboard';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">Welcome, <?php echo e($_SESSION['name']); ?></h1>

<div class="cards">
    <?php foreach ($counts as $status => $count): ?>
        <div class="card">
            <div class="card-label"><?php echo $status; ?></div>
            <div class="card-number"><?php echo $count; ?></div>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>
