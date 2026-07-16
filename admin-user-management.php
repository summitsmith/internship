<?php
require_once('constants/session-init.php');
require_once('constants/user-management-auth.php');
include('dbconfig.php');

if (!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : trim((string)$_SESSION['id']);
$_SESSION['id'] = $id;
if ($id === '') {
    header('Location:index.php');
    exit;
}

$adminSafe = mysqli_real_escape_string($conn, $id);
$adminRoleRes = mysqli_query($conn, "SELECT designation FROM user WHERE user_id='$adminSafe' LIMIT 1");
$adminRoleRow = $adminRoleRes ? mysqli_fetch_assoc($adminRoleRes) : null;
$adminRole = $adminRoleRow ? trim((string)$adminRoleRow['designation']) : '';
if ($adminRole !== 'admin' && $adminRole !== 'cord') {
    header('Location:index.php');
    exit;
}

$schemaError = '';
umuEnsureUserManagementSchema($conn, $schemaError);

function umuAdminUsersUrl($id, $q = '', $role = '') {
    $url = 'admin-user-management.php?id=' . urlencode($id);
    if ($q !== '') {
        $url .= '&q=' . urlencode($q);
    }
    if ($role !== '') {
        $url .= '&role=' . urlencode($role);
    }
    return $url;
}

$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
$roleFilter = isset($_GET['role']) ? trim((string)$_GET['role']) : '';
$statusMsg = isset($_GET['msg']) ? trim((string)$_GET['msg']) : '';
$statusType = isset($_GET['type']) ? trim((string)$_GET['type']) : 'ok';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $schemaError === '') {
    $targetId = isset($_POST['target_user']) ? trim((string)$_POST['target_user']) : '';
    $action = isset($_POST['action_type']) ? trim((string)$_POST['action_type']) : '';

    if ($targetId === '' || $action === '') {
        header('Location: ' . umuAdminUsersUrl($id, $q, $roleFilter) . '&type=error&msg=' . urlencode('Missing action details.'));
        exit;
    }

    $targetSafe = mysqli_real_escape_string($conn, $targetId);
    $userRes = mysqli_query($conn, "SELECT user_id, designation FROM user WHERE user_id='$targetSafe' LIMIT 1");
    if (!$userRes || mysqli_num_rows($userRes) !== 1) {
        header('Location: ' . umuAdminUsersUrl($id, $q, $roleFilter) . '&type=error&msg=' . urlencode('User not found.'));
        exit;
    }

    $u = mysqli_fetch_assoc($userRes);
    $targetRole = trim((string)$u['designation']);

    if ($targetId === $id && $action === 'delete') {
        header('Location: ' . umuAdminUsersUrl($id, $q, $roleFilter) . '&type=error&msg=' . urlencode('You cannot delete your own account.'));
        exit;
    }

    $newStatus = '';
    if ($action === 'activate') {
        $newStatus = 'active';
    } elseif ($action === 'deactivate') {
        $newStatus = 'inactive';
    } elseif ($action === 'delete') {
        $newStatus = 'deleted';
    } else {
        header('Location: ' . umuAdminUsersUrl($id, $q, $roleFilter) . '&type=error&msg=' . urlencode('Unsupported action.'));
        exit;
    }

    $statusSafe = mysqli_real_escape_string($conn, $newStatus);
    if (!mysqli_query($conn, "UPDATE user SET account_status='$statusSafe' WHERE user_id='$targetSafe'")) {
        header('Location: ' . umuAdminUsersUrl($id, $q, $roleFilter) . '&type=error&msg=' . urlencode('Could not update user status.'));
        exit;
    }

    umuWriteLoginAudit($conn, $targetId, '', $targetRole, 'admin_action', 'success', 'Admin changed account status to ' . $newStatus);

    header('Location: ' . umuAdminUsersUrl($id, $q, $roleFilter) . '&msg=' . urlencode('User status updated to ' . $newStatus . '.'));
    exit;
}

$where = "1=1";
if ($q !== '') {
    $qSafe = mysqli_real_escape_string($conn, $q);
    $where .= " AND (u.user_id LIKE '%$qSafe%' OR u.username LIKE '%$qSafe%' OR u.designation LIKE '%$qSafe%')";
}
if ($roleFilter !== '') {
    $roleSafe = mysqli_real_escape_string($conn, $roleFilter);
    $where .= " AND u.designation='$roleSafe'";
}

$summary = array(
    'total' => 0,
    'active' => 0,
    'inactive' => 0,
    'deleted' => 0,
    'setup_done' => 0,
);

$summarySql = "SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN IFNULL(account_status,'active')='active' THEN 1 ELSE 0 END) AS active,
    SUM(CASE WHEN IFNULL(account_status,'active')='inactive' THEN 1 ELSE 0 END) AS inactive,
    SUM(CASE WHEN IFNULL(account_status,'active')='deleted' THEN 1 ELSE 0 END) AS deleted,
    SUM(CASE WHEN EXISTS (SELECT 1 FROM password_recovery pr WHERE pr.user_id = user.user_id AND pr.status='Done') THEN 1 ELSE 0 END) AS setup_done
    FROM user";
$summaryRes = mysqli_query($conn, $summarySql);
if ($summaryRes && ($r = mysqli_fetch_assoc($summaryRes))) {
    $summary['total'] = (int)$r['total'];
    $summary['active'] = (int)$r['active'];
    $summary['inactive'] = (int)$r['inactive'];
    $summary['deleted'] = (int)$r['deleted'];
    $summary['setup_done'] = (int)$r['setup_done'];
}

$listSql = "SELECT
            u.user_id,
            u.username,
            u.designation,
            IFNULL(u.account_status, 'active') AS account_status,
            CASE WHEN EXISTS (
                SELECT 1 FROM password_recovery pr
                WHERE pr.user_id = u.user_id AND pr.status='Done'
            ) THEN 1 ELSE 0 END AS setup_done,
            (
                SELECT COUNT(*) FROM login_audit_logs l1
                WHERE l1.user_id = u.user_id AND l1.status='success'
            ) AS successful_logins,
            l2.auth_method AS last_auth_method,
            l2.ip_address AS last_ip,
            l2.location AS last_location,
            l2.created_at AS last_login_at
        FROM user u
        LEFT JOIN login_audit_logs l2
            ON l2.id = (
                SELECT l3.id FROM login_audit_logs l3
                WHERE l3.user_id = u.user_id AND l3.status='success'
                ORDER BY l3.id DESC LIMIT 1
            )
        WHERE $where
        ORDER BY u.designation ASC, u.user_id ASC
        LIMIT 500";
$listRes = mysqli_query($conn, $listSql);
$users = array();
if ($listRes) {
    while ($row = mysqli_fetch_assoc($listRes)) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>User Management - UMU Internship</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="css/modern-design.css?v=20260515a"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <style>
        .status-ok{background:#e7f9ef;border:1px solid #8ee3b2;color:#136c3a;padding:10px 12px;border-radius:8px;margin-bottom:14px;}
        .status-error{background:#fff1f0;border:1px solid #ffb8b3;color:#b42318;padding:10px 12px;border-radius:8px;margin-bottom:14px;}
        .toolbar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px;}
        .toolbar .input{max-width:360px;}
        .stats{display:grid;grid-template-columns:repeat(5,minmax(140px,1fr));gap:10px;margin-bottom:16px;}
        .stat-box{background:#f8fafc;border:1px solid #e5edf4;border-radius:10px;padding:10px 12px;}
        .stat-box .num{font-size:22px;font-weight:700;color:#0f172a;}
        .stat-box .label{font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:.04em;}
        .simple-table{width:100%;border-collapse:collapse;font-size:13px;}
        .simple-table th,.simple-table td{padding:10px;border-bottom:1px solid #e8edf4;text-align:left;vertical-align:top;}
        .chip{border-radius:999px;padding:3px 9px;font-size:11px;font-weight:700;display:inline-block;}
        .chip-active{background:#d1fadf;color:#065f46;}
        .chip-inactive{background:#fff4ce;color:#8a6d1d;}
        .chip-deleted{background:#fee4e2;color:#912018;}
        .chip-yes{background:#dbeafe;color:#1e3a8a;}
        .chip-no{background:#f1f5f9;color:#475569;}
        .action-form{display:flex;gap:6px;flex-wrap:wrap;}
        .btn-mini{border:none;border-radius:6px;padding:6px 9px;font-weight:600;cursor:pointer;color:#fff;}
        .btn-a{background:#0f9d58;}
        .btn-b{background:#d97706;}
        .btn-c{background:#e11d48;}
        @media (max-width: 1200px){.stats{grid-template-columns:repeat(2,minmax(140px,1fr));}}
    </style>
</head>
<body>
    <div class="main-container">
        <?php include('constants/header-modern.php'); ?>
        <?php include('constants/admin.php'); ?>

        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">User Management</h1>
                <p class="page-subtitle">Activate, deactivate or delete users, and monitor account setup/login activity.</p>
            </div>

            <?php if ($schemaError !== ''): ?>
                <div class="status-error"><?php echo htmlspecialchars($schemaError); ?></div>
            <?php endif; ?>
            <?php if ($statusMsg !== ''): ?>
                <div class="<?php echo $statusType === 'error' ? 'status-error' : 'status-ok'; ?>"><?php echo htmlspecialchars($statusMsg); ?></div>
            <?php endif; ?>

            <div class="stats">
                <div class="stat-box"><div class="num"><?php echo $summary['total']; ?></div><div class="label">Total Users</div></div>
                <div class="stat-box"><div class="num"><?php echo $summary['active']; ?></div><div class="label">Active</div></div>
                <div class="stat-box"><div class="num"><?php echo $summary['inactive']; ?></div><div class="label">Inactive</div></div>
                <div class="stat-box"><div class="num"><?php echo $summary['deleted']; ?></div><div class="label">Deleted</div></div>
                <div class="stat-box"><div class="num"><?php echo $summary['setup_done']; ?></div><div class="label">Setup Done</div></div>
            </div>

            <div class="content-card">
                <form class="toolbar" method="get" action="admin-user-management.php">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                    <input class="input" type="text" name="q" placeholder="Search by user ID, username, role" value="<?php echo htmlspecialchars($q); ?>">
                    <select class="input" style="max-width:220px;" name="role">
                        <option value="">All Roles</option>
                        <option value="student" <?php echo $roleFilter === 'student' ? 'selected' : ''; ?>>Student</option>
                        <option value="fieldsupervisor" <?php echo $roleFilter === 'fieldsupervisor' ? 'selected' : ''; ?>>Field Supervisor</option>
                        <option value="universitysupervisor" <?php echo $roleFilter === 'universitysupervisor' ? 'selected' : ''; ?>>University Supervisor</option>
                        <option value="admin" <?php echo $roleFilter === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="cord" <?php echo $roleFilter === 'cord' ? 'selected' : ''; ?>>Coordinator</option>
                    </select>
                    <button class="btn-login" type="submit"><i class="fas fa-search"></i> Filter</button>
                    <a class="btn-login" style="text-decoration:none;display:inline-flex;align-items:center;" href="<?php echo htmlspecialchars(umuAdminUsersUrl($id)); ?>"><i class="fas fa-rotate"></i>&nbsp;Reset</a>
                </form>

                <div style="overflow:auto;">
                    <table class="simple-table">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Setup</th>
                                <th>Logins</th>
                                <th>Last Login</th>
                                <th>IP</th>
                                <th>Location</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($users) === 0): ?>
                                <tr><td colspan="10">No users found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($users as $u): ?>
                                    <?php
                                        $status = trim((string)$u['account_status']);
                                        $chipClass = 'chip-active';
                                        if ($status === 'inactive') { $chipClass = 'chip-inactive'; }
                                        if ($status === 'deleted') { $chipClass = 'chip-deleted'; }
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars((string)$u['user_id']); ?></td>
                                        <td><?php echo htmlspecialchars((string)$u['username']); ?></td>
                                        <td><?php echo htmlspecialchars((string)$u['designation']); ?></td>
                                        <td><span class="chip <?php echo $chipClass; ?>"><?php echo htmlspecialchars($status); ?></span></td>
                                        <td><?php echo ((int)$u['setup_done'] === 1) ? '<span class="chip chip-yes">Done</span>' : '<span class="chip chip-no">Pending</span>'; ?></td>
                                        <td><?php echo (int)$u['successful_logins']; ?></td>
                                        <td><?php echo htmlspecialchars((string)($u['last_login_at'] ?: '-')); ?></td>
                                        <td><?php echo htmlspecialchars((string)($u['last_ip'] ?: '-')); ?></td>
                                        <td><?php echo htmlspecialchars((string)($u['last_location'] ?: '-')); ?></td>
                                        <td>
                                            <form method="post" class="action-form" action="admin-user-management.php?id=<?php echo urlencode($id); ?>&q=<?php echo urlencode($q); ?>&role=<?php echo urlencode($roleFilter); ?>">
                                                <input type="hidden" name="target_user" value="<?php echo htmlspecialchars((string)$u['user_id']); ?>">
                                                <button class="btn-mini btn-a" type="submit" name="action_type" value="activate">Activate</button>
                                                <button class="btn-mini btn-b" type="submit" name="action_type" value="deactivate">Deactivate</button>
                                                <button class="btn-mini btn-c" type="submit" name="action_type" value="delete" onclick="return confirm('Mark this user as deleted?');">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
