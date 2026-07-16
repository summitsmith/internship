<?php
include 'inactivity.php';
include 'dbconfig.php';
require_once 'constants/account-setup-email.php';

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

function bulkEmailRoles() {
    return array(
        'student' => array(
            'label' => 'Students',
            'table' => 'student',
            'id_col' => 'student_id'
        ),
        'universitysupervisor' => array(
            'label' => 'University Supervisors',
            'table' => 'universitysupervisor',
            'id_col' => 'univ_supervisor_id'
        ),
        'fieldsupervisor' => array(
            'label' => 'Field Supervisors',
            'table' => 'fieldsupervisor',
            'id_col' => 'f_supervisor_id'
        )
    );
}

function bulkEmailUrl($id, $role = 'student', $q = '') {
    $url = 'admin-bulk-email.php?id=' . urlencode((string)$id) . '&role=' . urlencode((string)$role);
    if ($q !== '') {
        $url .= '&q=' . urlencode((string)$q);
    }
    return $url;
}

function loadBulkRecipients($conn, $roleKey, $searchTerm = '', $limitIds = array()) {
    $roles = bulkEmailRoles();
    if (!isset($roles[$roleKey])) {
        return array();
    }

    $cfg = $roles[$roleKey];
    $table = $cfg['table'];
    $idCol = $cfg['id_col'];

    $whereParts = array("COALESCE(NULLIF(TRIM(email), ''), '') <> ''");

    if ($searchTerm !== '') {
        $term = mysqli_real_escape_string($conn, $searchTerm);
        $whereParts[] = "($idCol LIKE '%$term%' OR fname LIKE '%$term%' OR lname LIKE '%$term%' OR email LIKE '%$term%')";
    }

    if (is_array($limitIds) && count($limitIds) > 0) {
        $safe = array();
        foreach ($limitIds as $v) {
            $v = trim((string)$v);
            if ($v === '') {
                continue;
            }
            $safe[] = "'" . mysqli_real_escape_string($conn, $v) . "'";
        }
        if (count($safe) === 0) {
            return array();
        }
        $whereParts[] = $idCol . ' IN (' . implode(',', $safe) . ')';
    }

    $whereSql = implode(' AND ', $whereParts);
    $sql = "SELECT $idCol AS user_id, fname, lname, email FROM $table WHERE $whereSql ORDER BY lname ASC, fname ASC";

    $res = mysqli_query($conn, $sql);
    $rows = array();
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

$roles = bulkEmailRoles();
$role = isset($_GET['role']) ? trim((string)$_GET['role']) : 'student';
if (!isset($roles[$role])) {
    $role = 'student';
}
$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_bulk_email') {
    $role = isset($_POST['role']) ? trim((string)$_POST['role']) : 'student';
    if (!isset($roles[$role])) {
        $role = 'student';
    }

    $targetMode = isset($_POST['target_mode']) ? trim((string)$_POST['target_mode']) : 'all';
    $subject = trim((string)(isset($_POST['subject']) ? $_POST['subject'] : ''));
    $messageText = trim((string)(isset($_POST['message']) ? $_POST['message'] : ''));
    $selectedIds = isset($_POST['selected_ids']) && is_array($_POST['selected_ids']) ? $_POST['selected_ids'] : array();

    if ($subject === '' || $messageText === '') {
        $_SESSION['msg'] = 'Please provide both subject and message before sending.';
        $_SESSION['msg_type'] = 'error';
        header('Location: ' . bulkEmailUrl($id, $role));
        exit;
    }

    if ($targetMode !== 'all' && $targetMode !== 'selected') {
        $targetMode = 'all';
    }

    if ($targetMode === 'selected' && count($selectedIds) === 0) {
        $_SESSION['msg'] = 'Choose at least one recipient for Selected mode.';
        $_SESSION['msg_type'] = 'error';
        header('Location: ' . bulkEmailUrl($id, $role));
        exit;
    }

    $recipients = ($targetMode === 'all')
        ? loadBulkRecipients($conn, $role, '')
        : loadBulkRecipients($conn, $role, '', $selectedIds);

    if (count($recipients) === 0) {
        $_SESSION['msg'] = 'No recipients with valid emails were found for the selected role/filters.';
        $_SESSION['msg_type'] = 'error';
        header('Location: ' . bulkEmailUrl($id, $role));
        exit;
    }

    $successCount = 0;
    $failureCount = 0;
    $failureSamples = array();
    $roleLabel = $roles[$role]['label'];
    $introHtml = nl2br(htmlspecialchars($messageText, ENT_QUOTES, 'UTF-8'));

    foreach ($recipients as $rec) {
        $email = trim((string)$rec['email']);
        $name = trim(((string)$rec['fname']) . ' ' . ((string)$rec['lname']));
        if ($name === '') {
            $name = (string)$rec['user_id'];
        }

        $errorOut = '';
        $sent = umuSendSystemNotificationEmail(
            $email,
            $name,
            $subject,
            $subject,
            $introHtml,
            array(
                'Recipient ID' => (string)$rec['user_id'],
                'Recipient Group' => $roleLabel,
                'Sent By (Admin)' => (string)$id
            ),
            'Open Internship Portal',
            umuAppBaseUrl() . '/index.php',
            $messageText,
            $errorOut
        );

        if ($sent) {
            $successCount++;
        } else {
            $failureCount++;
            if (count($failureSamples) < 5) {
                $failureSamples[] = (string)$rec['user_id'] . ': ' . ($errorOut !== '' ? $errorOut : 'Email failed');
            }
        }
    }

    $msg = 'Bulk email complete. Sent: ' . $successCount . ', Failed: ' . $failureCount . '.';
    if ($failureCount > 0 && count($failureSamples) > 0) {
        $msg .= ' Sample errors: ' . implode(' | ', $failureSamples);
    }

    $_SESSION['msg'] = $msg;
    $_SESSION['msg_type'] = ($failureCount > 0) ? 'error' : 'ok';
    header('Location: ' . bulkEmailUrl($id, $role));
    exit;
}

$recipients = loadBulkRecipients($conn, $role, $q);
$statusMsg = isset($_SESSION['msg']) ? trim((string)$_SESSION['msg']) : '';
$statusType = isset($_SESSION['msg_type']) ? trim((string)$_SESSION['msg_type']) : 'ok';
unset($_SESSION['msg'], $_SESSION['msg_type']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Bulk Email</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
    <link rel="stylesheet" type="text/css" href="css/dashboard-modern.css?v=20260515a"/>
    <style>
        .bulk-wrap { padding-top: 88px; }
        .status-ok { background:#e7f9ef; border:1px solid #8ee3b2; color:#136c3a; padding:10px 12px; border-radius:8px; margin-bottom:14px; }
        .status-error { background:#fff1f0; border:1px solid #ffb8b3; color:#b42318; padding:10px 12px; border-radius:8px; margin-bottom:14px; }
        .form-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:10px; margin-bottom:12px; }
        .target-mode { display:flex; gap:14px; align-items:center; flex-wrap:wrap; margin-bottom:8px; }
        .recipient-box { border:1px solid #e1e5eb; border-radius:8px; max-height:420px; overflow:auto; background:#fff; }
        .recipient-table { width:100%; border-collapse:collapse; }
        .recipient-table th, .recipient-table td { padding:9px 10px; border-bottom:1px solid #edf1f7; font-size:13px; }
        .recipient-table th { position:sticky; top:0; background:#f8fafc; z-index:1; }
        .recipient-tools { display:flex; justify-content:space-between; gap:10px; align-items:center; margin:10px 0; flex-wrap:wrap; }
    </style>
</head>
<body>
<div class="page-container">
    <div class="page-sidebar">
        <?php include 'constants/admin.php'; ?>
    </div>

    <div class="page-content">
        <?php include 'constants/topbar.php'; ?>

        <ul class="breadcrumb">
            <li><a href="adminhome-modern.php?id=<?php echo urlencode($id); ?>">Home</a></li>
            <li class="active">Bulk Email</li>
        </ul>

        <div class="page-content-wrap bulk-wrap">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><strong>Admin Bulk Email</strong></h3>
                </div>
                <div class="panel-body">
                    <?php if ($statusMsg !== ''): ?>
                        <div class="<?php echo $statusType === 'error' ? 'status-error' : 'status-ok'; ?>"><?php echo htmlspecialchars($statusMsg); ?></div>
                    <?php endif; ?>

                    <form method="get" class="form-grid" action="admin-bulk-email.php">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                        <div>
                            <label for="roleFilter"><strong>Recipient Role</strong></label>
                            <select class="form-control" id="roleFilter" name="role">
                                <?php foreach ($roles as $key => $cfg): ?>
                                    <option value="<?php echo htmlspecialchars($key); ?>" <?php echo $role === $key ? 'selected' : ''; ?>><?php echo htmlspecialchars($cfg['label']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="searchRecipients"><strong>Search Recipients</strong></label>
                            <input class="form-control" id="searchRecipients" type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="ID, name or email">
                        </div>
                        <div style="display:flex;align-items:flex-end;gap:8px;">
                            <button type="submit" class="btn btn-info"><i class="fa fa-search"></i> Apply</button>
                            <a class="btn btn-default" href="<?php echo htmlspecialchars(bulkEmailUrl($id, $role)); ?>">Reset</a>
                        </div>
                    </form>

                    <form method="post" action="admin-bulk-email.php?id=<?php echo urlencode($id); ?>&role=<?php echo urlencode($role); ?>">
                        <input type="hidden" name="action" value="send_bulk_email">
                        <input type="hidden" name="role" value="<?php echo htmlspecialchars($role); ?>">

                        <div class="target-mode">
                            <strong>Send To:</strong>
                            <label><input type="radio" name="target_mode" value="all" checked> All <?php echo htmlspecialchars($roles[$role]['label']); ?></label>
                            <label><input type="radio" name="target_mode" value="selected"> Selected Individuals</label>
                        </div>

                        <div class="form-group">
                            <label for="mailSubject"><strong>Subject</strong></label>
                            <input type="text" class="form-control" id="mailSubject" name="subject" maxlength="180" required>
                        </div>

                        <div class="form-group">
                            <label for="mailBody"><strong>Message</strong></label>
                            <textarea class="form-control" id="mailBody" name="message" rows="6" required placeholder="Type your message here..."></textarea>
                        </div>

                        <div class="recipient-tools">
                            <div>
                                <strong><?php echo number_format(count($recipients)); ?></strong> recipients loaded for <?php echo htmlspecialchars($roles[$role]['label']); ?>.
                            </div>
                            <div>
                                <label style="margin:0;"><input type="checkbox" id="toggleAllRecipients"> Select all listed</label>
                            </div>
                        </div>

                        <div class="recipient-box">
                            <table class="recipient-table">
                                <thead>
                                    <tr>
                                        <th style="width:40px;">Pick</th>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($recipients) === 0): ?>
                                        <tr><td colspan="4">No recipients with valid emails found.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($recipients as $r):
                                            $rid = (string)$r['user_id'];
                                            $rname = trim(((string)$r['fname']) . ' ' . ((string)$r['lname']));
                                            if ($rname === '') {
                                                $rname = $rid;
                                            }
                                        ?>
                                            <tr>
                                                <td><input type="checkbox" class="recipient-check" name="selected_ids[]" value="<?php echo htmlspecialchars($rid); ?>"></td>
                                                <td><?php echo htmlspecialchars($rid); ?></td>
                                                <td><?php echo htmlspecialchars($rname); ?></td>
                                                <td><?php echo htmlspecialchars((string)$r['email']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div style="margin-top:12px;">
                            <button type="submit" class="btn btn-success"><i class="fa fa-envelope"></i> Send Email</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var modeInputs = document.querySelectorAll('input[name="target_mode"]');
    var rowChecks = document.querySelectorAll('.recipient-check');
    var toggleAll = document.getElementById('toggleAllRecipients');

    function selectedModeActive() {
        var i;
        for (i = 0; i < modeInputs.length; i++) {
            if (modeInputs[i].checked && modeInputs[i].value === 'selected') {
                return true;
            }
        }
        return false;
    }

    function syncCheckboxState() {
        var enabled = selectedModeActive();
        var i;
        for (i = 0; i < rowChecks.length; i++) {
            rowChecks[i].disabled = !enabled;
            if (!enabled) {
                rowChecks[i].checked = false;
            }
        }
        toggleAll.disabled = !enabled;
        if (!enabled) {
            toggleAll.checked = false;
        }
    }

    var j;
    for (j = 0; j < modeInputs.length; j++) {
        modeInputs[j].addEventListener('change', syncCheckboxState);
    }

    toggleAll.addEventListener('change', function () {
        if (!selectedModeActive()) {
            return;
        }
        var i;
        for (i = 0; i < rowChecks.length; i++) {
            rowChecks[i].checked = toggleAll.checked;
        }
    });

    syncCheckboxState();
})();
</script>
</body>
</html>
