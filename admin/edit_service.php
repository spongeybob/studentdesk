<?php
// ADMIN - edit an existing service
require_once '../includes/auth.php';
require_admin();
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT id, name, description, is_active FROM services WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    header("Location: services.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($name === '') {
        $error = 'Service name is required.';
    } else {
        // UPDATE - save the changes back to the same service row
        $stmt = mysqli_prepare($conn, "UPDATE services SET name = ?, description = ?, is_active = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssii", $name, $description, $is_active, $id);
        mysqli_stmt_execute($stmt);
        header("Location: services.php?updated=1");
        exit;
    }
    // keep the edited values on screen if there was an error
    $service['name'] = $name;
    $service['description'] = $description;
    $service['is_active'] = $is_active;
}

$page_title = 'Edit Service';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">Edit Service</h1>

<div class="form-card">
    <?php if ($error): ?>
        <div class="error"><?php echo e($error); ?></div>
    <?php endif; ?>
    <form method="post" action="edit_service.php?id=<?php echo $service['id']; ?>">
        <div class="form-group">
            <label for="name">Service Name</label>
            <input type="text" id="name" name="name" value="<?php echo e($service['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo e($service['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" style="width:auto;" <?php echo $service['is_active'] ? 'checked' : ''; ?>>
                Active (visible to students)
            </label>
        </div>
        <button type="submit" class="btn">Save Changes</button>
        <a href="services.php" class="btn btn-light">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
