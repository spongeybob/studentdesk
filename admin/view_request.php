<?php
// ADMIN - open one request, change its status and leave a note
require_once '../includes/auth.php';
require_admin();
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);
$statuses = ['Pending', 'In Process', 'Ready', 'Released', 'Rejected'];
$saved = false;

// save the change first, then reload the record so the page shows the new values
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_status = $_POST['status'] ?? '';
    $admin_note = trim($_POST['admin_note'] ?? '');

    if (in_array($new_status, $statuses)) {
        $stmt = mysqli_prepare($conn, "UPDATE requests SET status = ?, admin_note = ?, date_updated = NOW() WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $new_status, $admin_note, $id);
        mysqli_stmt_execute($stmt);
        $saved = true;
    }
}

// load the request together with the student name and the service name
$stmt = mysqli_prepare($conn, "SELECT requests.*, users.name AS student_name, users.email,
                                      services.name AS service_name
                               FROM requests
                               JOIN users ON users.id = requests.user_id
                               JOIN services ON services.id = requests.service_id
                               WHERE requests.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$request = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$request) {
    header("Location: requests.php");
    exit;
}

$page_title = 'Update Request';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">Request #<?php echo (int)$request['id']; ?></h1>

<div class="form-card">
    <?php if ($saved): ?>
        <div class="card" style="background:#E7F6EC; margin-bottom:16px;">Request updated.</div>
    <?php endif; ?>

    <p><strong>Student:</strong> <?php echo e($request['student_name']); ?> (<?php echo e($request['email']); ?>)</p>
    <p><strong>Service:</strong> <?php echo e($request['service_name']); ?></p>
    <p><strong>Date submitted:</strong> <?php echo $request['date_submitted']; ?></p>
    <p><strong>Current status:</strong> <?php echo status_badge($request['status']); ?></p>
    <p><strong>Details from the student:</strong><br>
        <?php echo nl2br(e($request['details'] ?? '')); ?>
    </p>

    <hr style="border:none; border-top:1px solid #E5E7EB; margin:18px 0;">

    <form method="post" action="view_request.php?id=<?php echo (int)$request['id']; ?>">
        <div class="form-group">
            <label for="status">Change status</label>
            <select id="status" name="status" required>
                <?php foreach ($statuses as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo $request['status'] === $s ? 'selected' : ''; ?>>
                        <?php echo $s; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="admin_note">Note for the student</label>
            <textarea id="admin_note" name="admin_note"><?php echo e($request['admin_note'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn">Save Changes</button>
        <a href="requests.php" class="btn btn-light">Back to Requests</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
