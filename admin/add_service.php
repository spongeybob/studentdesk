<?php
// ADMIN - add a new service
require_once '../includes/auth.php';
require_admin();
require_once '../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($name === '') {
        $error = 'Service name is required.';
    } else {
        // CREATE - add the new service to the database
        // is_active decides whether students can see it in their dropdown
        $stmt = mysqli_prepare($conn, "INSERT INTO services (name, description, is_active) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssi", $name, $description, $is_active);
        mysqli_stmt_execute($stmt);
        header("Location: services.php?added=1");
        exit;
    }
}

$page_title = 'Add Service';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">Add Service</h1>

<div class="form-card">
    <?php if ($error): ?>
        <div class="error"><?php echo e($error); ?></div>
    <?php endif; ?>
    <form method="post" action="add_service.php">
        <div class="form-group">
            <label for="name">Service Name</label>
            <input type="text" id="name" name="name" value="<?php echo e($_POST['name'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo e($_POST['description'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" style="width:auto;" checked>
                Active (visible to students)
            </label>
        </div>
        <button type="submit" class="btn">Save Service</button>
        <a href="services.php" class="btn btn-light">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
