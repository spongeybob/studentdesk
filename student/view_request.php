<?php
require_once '../includes/auth.php';
require_login();
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);

// a student can only open their own request (user_id is checked here too)
$stmt = mysqli_prepare($conn, "
    SELECT
        requests.*,
        services.name
    FROM requests
    JOIN services ON services.id = requests.service_id
    WHERE requests.id = ?
      AND requests.user_id = ?
");

mysqli_stmt_bind_param($stmt, "ii", $id, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);

$request = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$request) {
    header("Location: my_requests.php");
    exit;
}

$page_title = "Request Details";
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">Request Details</h1>

<div class="form-card">
    <p><strong>Service:</strong> <?php echo e($request['name']); ?></p>
    <p><strong>Date submitted:</strong> <?php echo $request['date_submitted']; ?></p>
    <p><strong>Status:</strong> <?php echo status_badge($request['status']); ?></p>

    <p><strong>Details:</strong><br>
        <?php echo nl2br(e($request['details'] ?? '')); ?>
    </p>

    <p><strong>Note from the admin:</strong><br>
        <?php echo $request['admin_note'] ? nl2br(e($request['admin_note'])) : '<span style="color:var(--muted);">No note yet.</span>'; ?>
    </p>

    <a href="my_requests.php" class="btn btn-light">Back to My Requests</a>
</div>

<?php include '../includes/footer.php'; ?>
