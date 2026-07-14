<?php
require_once '../includes/auth.php';
require_login();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $service_id = $_POST['service_id'];
    $details = trim($_POST['details']);

    // save the new request into the database
    //the status always starts as pending, and the user_id comes from the
    // session, not the form, so a student cannot submit as somebody alse
    $stmt = mysqli_prepare($conn, "INSERT INTO requests (user_id, service_id, details, status, date_submitted) VALUES (?, ?, ?, 'Pending', NOW())");
    mysqli_stmt_bind_param($stmt, "iis", $_SESSION['user_id'], $service_id, $details);
    mysqli_stmt_execute($stmt);

    $success = "Request submitted successfully!";
}

$services = mysqli_query($conn, "SELECT * FROM services WHERE is_active = 1");

$page_title = "New Request";
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">New Request</h1>

<div class="form-card">
    <?php if (isset($success)): ?>
        <div class="card" style="background:#E7F6EC; margin-bottom:16px;">
            <?php echo $success; ?>
            <a href="my_requests.php">View my requests</a>
        </div>
    <?php endif; ?>

    <form method="POST" action="new_request.php">
        <div class="form-group">
            <label for="service_id">Service</label>
            <select id="service_id" name="service_id" required>
                <?php while ($row = mysqli_fetch_assoc($services)): ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo e($row['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="details">Details</label>
            <textarea id="details" name="details" required></textarea>
        </div>

        <button type="submit" class="btn">Submit Request</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
