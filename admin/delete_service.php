<?php
// ADMIN - delete a service, with a confirm step first
require_once '../includes/auth.php';
require_admin();
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT id, name FROM services WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    header("Location: services.php");
    exit;
}

// confirmed - actually delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    // DELETE - this only runs after the admin has confirmed on the previous
    //screeen, so a sevice can never be deleted just by opening a link
    $stmt = mysqli_prepare($conn, "DELETE FROM services WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: services.php?deleted=1");
    exit;
}

$page_title = 'Delete Service';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">Delete Service</h1>

<div class="form-card">
    <p>Are you sure you want to delete <strong><?php echo e($service['name']); ?></strong>?</p>
    <p style="color:var(--muted); font-size:14px;">This cannot be undone. Requests already made for this service will keep their record.</p>
    <form method="post" action="delete_service.php?id=<?php echo $service['id']; ?>">
        <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
        <button type="submit" name="confirm" value="1" class="btn btn-danger">Yes, Delete</button>
        <a href="services.php" class="btn btn-light">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
