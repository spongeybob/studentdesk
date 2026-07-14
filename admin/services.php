<?php
// ADMIN - list of services, with links to add/edit/delete
require_once '../includes/auth.php';
require_admin();
require_once '../config/db.php';

$services = [];
$result = mysqli_query($conn, "SELECT id, name, description, is_active FROM services ORDER BY name");
while ($row = mysqli_fetch_assoc($result)) {
    $services[] = $row;
}

$page_title = 'Manage Services';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">Manage Services</h1>

<?php if (isset($_GET['added'])): ?>
    <div class="card" style="margin-bottom:16px;">Service added.</div>
<?php elseif (isset($_GET['updated'])): ?>
    <div class="card" style="margin-bottom:16px;">Service updated.</div>
<?php elseif (isset($_GET['deleted'])): ?>
    <div class="card" style="margin-bottom:16px;">Service deleted.</div>
<?php endif; ?>

<div style="margin-bottom:16px;">
    <a href="add_service.php" class="btn">+ Add Service</a>
</div>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($services)): ?>
            <tr><td colspan="4">No services yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($services as $s): ?>
            <tr>
                <td><?php echo e($s['name']); ?></td>
                <td><?php echo e($s['description']); ?></td>
                <td>
                    <?php if ($s['is_active']): ?>
                        <span class="badge released">Active</span>
                    <?php else: ?>
                        <span class="badge rejected">Inactive</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="edit_service.php?id=<?php echo $s['id']; ?>" class="btn btn-light btn-sm">Edit</a>
                    <a href="delete_service.php?id=<?php echo $s['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
