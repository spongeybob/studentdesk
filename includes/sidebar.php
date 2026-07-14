<?php
// left menu + top bar. include this right after header.php.
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$cur  = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="brand">StudentDesk</div>
    <nav>
    <?php if ($role === 'admin'): ?>
        <a href="../admin/dashboard.php" class="<?php echo $cur==='dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
        <a href="../admin/requests.php" class="<?php echo $cur==='requests.php' ? 'active' : ''; ?>">Requests</a>
        <a href="../admin/services.php" class="<?php echo in_array($cur, ['services.php','add_service.php','edit_service.php']) ? 'active' : ''; ?>">Services</a>
    <?php else: ?>
        <a href="../student/dashboard.php" class="<?php echo $cur==='dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
        <a href="../student/new_request.php" class="<?php echo $cur==='new_request.php' ? 'active' : ''; ?>">New Request</a>
        <a href="../student/my_requests.php" class="<?php echo in_array($cur, ['my_requests.php','view_request.php']) ? 'active' : ''; ?>">My Requests</a>
    <?php endif; ?>
        <a href="../logout.php" class="logout">Logout</a>
    </nav>
</aside>
<main class="content">
    <div class="topbar">
        <div class="topbar-title"><?php echo e($page_title); ?></div>
        <div class="user"><?php echo e($_SESSION['name'] ?? ''); ?></div>
    </div>
    <div class="page-body">
