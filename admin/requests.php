<?php
// ADMIN - list of all requests, with filters by status and service
require_once '../includes/auth.php';
require_admin();
require_once '../config/db.php';

$statuses = ['Pending', 'In Process', 'Ready', 'Released', 'Rejected'];

$filter_status  = $_GET['status'] ?? '';
$filter_service = (int)($_GET['service_id'] ?? 0);

// build the query, adding a filter only if one was chosen
$sql = "SELECT requests.id,
               users.name AS student_name,
               services.name AS service_name,
               requests.status,
               requests.date_submitted
        FROM requests
        JOIN users ON users.id = requests.user_id
        JOIN services ON services.id = requests.service_id
        WHERE 1";

$params = [];
$types  = '';

if (in_array($filter_status, $statuses)) {
    $sql .= " AND requests.status = ?";
    $types .= 's';
    $params[] = $filter_status;
}

if ($filter_service > 0) {
    $sql .= " AND requests.service_id = ?";
    $types .= 'i';
    $params[] = $filter_service;
}

$sql .= " ORDER BY requests.date_submitted DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// list of services for the filter dropdown
$services = mysqli_query($conn, "SELECT id, name FROM services ORDER BY name");

$page_title = 'Requests';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h1 class="page-title">All Requests</h1>

<div class="form-card" style="max-width:100%; margin-bottom:16px;">
    <form method="get" action="requests.php" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
        <div class="form-group" style="margin-bottom:0;">
            <label for="status">Filter by status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                <?php foreach ($statuses as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo $filter_status === $s ? 'selected' : ''; ?>>
                        <?php echo $s; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label for="service_id">Filter by service</label>
            <select id="service_id" name="service_id">
                <option value="0">All services</option>
                <?php while ($srv = mysqli_fetch_assoc($services)): ?>
                    <option value="<?php echo $srv['id']; ?>" <?php echo $filter_service === (int)$srv['id'] ? 'selected' : ''; ?>>
                        <?php echo e($srv['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn">Filter</button>
        <a href="requests.php" class="btn btn-light">Reset</a>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>Student</th>
            <th>Service</th>
            <th>Status</th>
            <th>Date Submitted</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) === 0): ?>
            <tr><td colspan="5">No requests found.</td></tr>
        <?php endif; ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo e($row['student_name']); ?></td>
                <td><?php echo e($row['service_name']); ?></td>
                <td><?php echo status_badge($row['status']); ?></td>
                <td><?php echo $row['date_submitted']; ?></td>
                <td>
                    <a href="view_request.php?id=<?php echo $row['id']; ?>" class="btn btn-light btn-sm">Open</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
