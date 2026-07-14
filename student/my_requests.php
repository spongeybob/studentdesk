<?php
require_once '../includes/auth.php';
require_login();
require_once '../config/db.php';

// get only the request that belong to the logged in student
// the JOIN pulls the service name form the services table, because the 
// request table only stores the service id number, not its name
$stmt = mysqli_prepare($conn, "
    SELECT
        requests.id,
        services.name,
        requests.status,
        requests.date_submitted
    FROM requests
    JOIN services ON services.id = requests.service_id
    WHERE requests.user_id = ?
    ORDER BY requests.date_submitted DESC
");

mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$page_title = "My Requests";
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">My Requests</h1>

<table>
    <thead>
        <tr>
            <th>Service</th>
            <th>Status</th>
            <th>Date Submitted</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) === 0): ?>
            <tr><td colspan="4">You have no requests yet. <a href="new_request.php">Make one now</a>.</td></tr>
        <?php endif; ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo e($row['name']); ?></td>
                <td><?php echo status_badge($row['status']); ?></td>
                <td><?php echo $row['date_submitted']; ?></td>
                <td>
                    <a href="view_request.php?id=<?php echo $row['id']; ?>" class="btn btn-light btn-sm">View</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
