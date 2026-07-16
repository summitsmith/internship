<?php
require_once('constants/session-init.php');
require_once('constants/google-auth.php');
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

$adminCheckSql = "SELECT designation FROM user WHERE user_id='" . mysqli_real_escape_string($conn, $id) . "' LIMIT 1";
$adminCheckRes = mysqli_query($conn, $adminCheckSql);
$adminRow = $adminCheckRes ? mysqli_fetch_assoc($adminCheckRes) : null;
$adminRole = $adminRow ? trim((string)$adminRow['designation']) : '';
if ($adminRole !== 'admin' && $adminRole !== 'cord') {
    header('Location:index.php');
    exit;
}

$schemaError = '';
umuEnsureGoogleAuthColumns($conn, $schemaError);

$statusMessage = '';
$statusType = 'ok';
if (isset($_GET['msg']) && $_GET['msg'] !== '') {
    $statusMessage = (string)$_GET['msg'];
}
if (isset($_GET['type']) && $_GET['type'] === 'error') {
    $statusType = 'error';
}
if ($schemaError !== '') {
    $statusMessage = $schemaError;
    $statusType = 'error';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $schemaError === '') {
    $targetId = isset($_POST['user_id']) ? trim((string)$_POST['user_id']) : '';
    $newState = isset($_POST['google_enabled']) ? trim((string)$_POST['google_enabled']) : '0';

    if ($targetId === '') {
        header('Location: admin-google-auth.php?id=' . urlencode($id) . '&type=error&msg=' . urlencode('User ID is required.'));
        exit;
    }

    $targetSafe = mysqli_real_escape_string($conn, $targetId);
    $fetchSql = "SELECT user_id, username, designation, auth_email, google_enabled FROM user WHERE user_id='$targetSafe' LIMIT 1";
    $fetchRes = mysqli_query($conn, $fetchSql);
    if (!$fetchRes || mysqli_num_rows($fetchRes) !== 1) {
        header('Location: admin-google-auth.php?id=' . urlencode($id) . '&type=error&msg=' . urlencode('User account not found.'));
        exit;
    }

    $user = mysqli_fetch_assoc($fetchRes);
    $username = trim((string)$user['username']);
    $enable = ($newState === '1') ? 1 : 0;

    if ($enable === 1 && !umuIsAllowedGoogleEmail($username)) {
        header('Location: admin-google-auth.php?id=' . urlencode($id) . '&type=error&msg=' . urlencode('Google login can only be enabled for @umu.ac.ug or @stud.umu.ac.ug usernames.'));
        exit;
    }

    $enableSql = "UPDATE user
                  SET google_enabled = $enable,
                      auth_email = CASE
                          WHEN $enable = 1 AND (auth_email IS NULL OR auth_email='') THEN '" . mysqli_real_escape_string($conn, $username) . "'
                          ELSE auth_email
                      END,
                      google_sub = CASE
                          WHEN $enable = 0 THEN NULL
                          ELSE google_sub
                      END
                  WHERE user_id='$targetSafe'";

    if (!mysqli_query($conn, $enableSql)) {
        header('Location: admin-google-auth.php?id=' . urlencode($id) . '&type=error&msg=' . urlencode('Could not update Google login state.'));
        exit;
    }

    $msg = $enable === 1 ? 'Google login enabled for ' . $targetId . '.' : 'Google login disabled for ' . $targetId . '.';
    header('Location: admin-google-auth.php?id=' . urlencode($id) . '&msg=' . urlencode($msg));
    exit;
}

$search = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
$allowedRoles = "'student','fieldsupervisor','universitysupervisor','admin','cord'";
$where = "designation IN ($allowedRoles)";
if ($search !== '') {
    $searchSafe = mysqli_real_escape_string($conn, $search);
    $where .= " AND (user_id LIKE '%$searchSafe%' OR username LIKE '%$searchSafe%' OR designation LIKE '%$searchSafe%' OR auth_email LIKE '%$searchSafe%')";
}

$listSql = "SELECT user_id, username, designation, auth_email, google_enabled, google_sub
            FROM user
            WHERE $where
            ORDER BY designation ASC, user_id ASC
            LIMIT 300";
$listRes = mysqli_query($conn, $listSql);
$rows = array();
if ($listRes) {
    while ($r = mysqli_fetch_assoc($listRes)) {
        $rows[] = $r;
    }
}

function adminGoogleUrl($path, $id) {
    return $id !== '' ? $path . '?id=' . urlencode($id) : $path;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Google Auth Controls - UMU Internship</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="css/modern-design.css?v=20260515a"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <style>
        .status-ok{background:#e7f9ef;border:1px solid #8ee3b2;color:#136c3a;padding:10px 12px;border-radius:8px;margin-bottom:14px;}
        .status-error{background:#fff1f0;border:1px solid #ffb8b3;color:#b42318;padding:10px 12px;border-radius:8px;margin-bottom:14px;}
        .toolbar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px;}
        .toolbar .input{max-width:360px;}
        .simple-table{width:100%;border-collapse:collapse;font-size:14px;}
        .simple-table th,.simple-table td{padding:10px;border-bottom:1px solid #e8edf4;text-align:left;vertical-align:top;}
        .badge-on{background:#d1fadf;color:#065f46;border-radius:999px;padding:2px 10px;font-size:12px;font-weight:700;display:inline-block;}
        .badge-off{background:#fee4e2;color:#912018;border-radius:999px;padding:2px 10px;font-size:12px;font-weight:700;display:inline-block;}
        .role-chip{background:#eef4ff;color:#1e3a8a;border-radius:999px;padding:2px 10px;font-size:12px;font-weight:600;display:inline-block;}
        .inline-form{display:flex;gap:8px;align-items:center;}
        .btn-small{padding:6px 10px;border:none;border-radius:6px;cursor:pointer;font-weight:600;}
        .btn-enable{background:#0f9d58;color:#fff;}
        .btn-disable{background:#e11d48;color:#fff;}
    </style>
</head>
<body>
    <div class="main-container">
        <?php include('constants/header-modern.php'); ?>
        <?php include('constants/admin.php'); ?>

        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Google Login Controls</h1>
                <p class="page-subtitle">Manage account-level Google sign-in without exposing password data.</p>
            </div>

            <div class="content-card" style="margin-bottom:16px;">
                <strong>Schema note:</strong>
                Legacy user attributes remain intact: <code>user_id</code>, <code>username</code>, <code>password</code>, <code>designation</code>.
                Added fields are auth-only: <code>auth_email</code>, <code>google_enabled</code>, <code>google_sub</code>.
            </div>

            <div class="content-card">
                <?php if ($statusMessage !== ''): ?>
                    <div class="<?php echo $statusType === 'error' ? 'status-error' : 'status-ok'; ?>"><?php echo htmlspecialchars($statusMessage); ?></div>
                <?php endif; ?>

                <form class="toolbar" method="get" action="admin-google-auth.php">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                    <input class="input" type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by user ID, username, role or auth email">
                    <button class="btn-login" type="submit"><i class="fas fa-search"></i> Search</button>
                    <a class="btn-login" style="text-decoration:none;display:inline-flex;align-items:center;" href="<?php echo htmlspecialchars(adminGoogleUrl('admin-google-auth.php', $id)); ?>">
                        <i class="fas fa-rotate"></i>&nbsp;Reset
                    </a>
                </form>

                <div style="overflow:auto;">
                    <table class="simple-table">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Username</th>
                                <th>Designation</th>
                                <th>Auth Email</th>
                                <th>Google State</th>
                                <th>Linked Google</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($rows) === 0): ?>
                                <tr><td colspan="7">No users found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($rows as $row): ?>
                                    <?php
                                        $targetId = (string)$row['user_id'];
                                        $username = (string)$row['username'];
                                        $designation = (string)$row['designation'];
                                        $authEmail = isset($row['auth_email']) ? (string)$row['auth_email'] : '';
                                        $enabled = isset($row['google_enabled']) && (int)$row['google_enabled'] === 1;
                                        $linked = isset($row['google_sub']) && trim((string)$row['google_sub']) !== '';
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($targetId); ?></td>
                                        <td><?php echo htmlspecialchars($username); ?></td>
                                        <td><span class="role-chip"><?php echo htmlspecialchars($designation); ?></span></td>
                                        <td><?php echo htmlspecialchars($authEmail); ?></td>
                                        <td><?php echo $enabled ? '<span class="badge-on">Enabled</span>' : '<span class="badge-off">Disabled</span>'; ?></td>
                                        <td><?php echo $linked ? 'Yes' : 'No'; ?></td>
                                        <td>
                                            <form method="post" class="inline-form" action="admin-google-auth.php?id=<?php echo urlencode($id); ?><?php echo $search !== '' ? '&q=' . urlencode($search) : ''; ?>">
                                                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($targetId); ?>">
                                                <input type="hidden" name="google_enabled" value="<?php echo $enabled ? '0' : '1'; ?>">
                                                <button type="submit" class="btn-small <?php echo $enabled ? 'btn-disable' : 'btn-enable'; ?>" <?php echo (!$enabled && !umuIsAllowedGoogleEmail($username)) ? 'disabled title="Requires allowed UMU email" style="opacity:.5;cursor:not-allowed;"' : ''; ?>>
                                                    <?php echo $enabled ? 'Disable' : 'Enable'; ?>
                                                </button>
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
