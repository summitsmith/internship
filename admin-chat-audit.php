<?php
require_once('constants/session-init.php');
require_once('constants/user-management-auth.php');
include('dbconfig.php');

if (!isset($_SESSION['id']) || trim((string)$_SESSION['id']) === '') {
    header('Location:index.php');
    exit;
}

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : trim((string)$_SESSION['id']);
$_SESSION['id'] = $id;
$adminSafe = mysqli_real_escape_string($conn, $id);
$adminRoleRes = mysqli_query($conn, "SELECT designation FROM user WHERE user_id='$adminSafe' LIMIT 1");
$adminRoleRow = $adminRoleRes ? mysqli_fetch_assoc($adminRoleRes) : null;
$adminRole = $adminRoleRow ? trim((string)$adminRoleRow['designation']) : '';
if ($adminRole !== 'admin' && $adminRole !== 'cord') {
    header('Location:index.php');
    exit;
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `chat_messages` (
    `id` BIGINT(20) NOT NULL AUTO_INCREMENT,
    `sender_id` VARCHAR(50) NOT NULL,
    `recipient_id` VARCHAR(50) NOT NULL,
    `message_text` TEXT NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `read_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_chat_sender` (`sender_id`),
    KEY `idx_chat_recipient` (`recipient_id`),
    KEY `idx_chat_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

function auditUserMeta($conn, $userId, $designation, $username) {
    $name = trim((string)$username);
    $safeId = mysqli_real_escape_string($conn, (string)$userId);
    $role = strtolower(trim((string)$designation));

    if ($role === 'student') {
        $res = mysqli_query($conn, "SELECT fname, lname FROM student WHERE student_id = '$safeId' LIMIT 1");
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $candidate = trim(((string)$row['fname']).' '.((string)$row['lname']));
            if ($candidate !== '') {
                $name = $candidate;
            }
        }
    } elseif ($role === 'universitysupervisor') {
        $res = mysqli_query($conn, "SELECT fname, lname FROM universitysupervisor WHERE univ_supervisor_id = '$safeId' LIMIT 1");
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $candidate = trim(((string)$row['fname']).' '.((string)$row['lname']));
            if ($candidate !== '') {
                $name = $candidate;
            }
        }
    } elseif ($role === 'fieldsupervisor') {
        $res = mysqli_query($conn, "SELECT fname, lname FROM fieldsupervisor WHERE f_supervisor_id = '$safeId' LIMIT 1");
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $candidate = trim(((string)$row['fname']).' '.((string)$row['lname']));
            if ($candidate !== '') {
                $name = $candidate;
            }
        }
    }

    return $name !== '' ? $name : (string)$userId;
}

$allUsers = array();
$userMap = array();
$userRes = mysqli_query($conn, "SELECT user_id, username, designation, IFNULL(account_status, 'active') AS account_status FROM user WHERE IFNULL(account_status, 'active') <> 'deleted' ORDER BY designation ASC, username ASC");
if ($userRes) {
    while ($row = mysqli_fetch_assoc($userRes)) {
        $label = auditUserMeta($conn, (string)$row['user_id'], (string)$row['designation'], (string)$row['username']);
        $allUsers[] = array(
            'id' => (string)$row['user_id'],
            'designation' => (string)$row['designation'],
            'label' => $label
        );
        $userMap[(string)$row['user_id']] = $label.' ('.trim((string)$row['designation']).')';
    }
}

$userFilter = isset($_GET['user_id']) ? trim((string)$_GET['user_id']) : '';
$peerFilter = isset($_GET['peer_id']) ? trim((string)$_GET['peer_id']) : '';

$where = '1=1';
if ($userFilter !== '') {
    $safe = mysqli_real_escape_string($conn, $userFilter);
    $where .= " AND (cm.sender_id = '$safe' OR cm.recipient_id = '$safe')";
}
if ($peerFilter !== '') {
    $safe = mysqli_real_escape_string($conn, $peerFilter);
    $where .= " AND (cm.sender_id = '$safe' OR cm.recipient_id = '$safe')";
}
if ($userFilter !== '' && $peerFilter !== '') {
    $safeUser = mysqli_real_escape_string($conn, $userFilter);
    $safePeer = mysqli_real_escape_string($conn, $peerFilter);
    $where .= " AND ((cm.sender_id = '$safeUser' AND cm.recipient_id = '$safePeer') OR (cm.sender_id = '$safePeer' AND cm.recipient_id = '$safeUser'))";
}

$summary = array('messages' => 0, 'participants' => 0);
$sumSql = "SELECT COUNT(*) AS total_messages, COUNT(DISTINCT sender_id) + COUNT(DISTINCT recipient_id) AS participants FROM chat_messages cm WHERE $where";
$sumRes = mysqli_query($conn, $sumSql);
if ($sumRes && ($sumRow = mysqli_fetch_assoc($sumRes))) {
    $summary['messages'] = (int)$sumRow['total_messages'];
    $summary['participants'] = (int)$sumRow['participants'];
}

$rows = array();
$listSql = "SELECT cm.id, cm.sender_id, cm.recipient_id, cm.message_text, cm.created_at, cm.read_at
            FROM chat_messages cm
            WHERE $where
            ORDER BY cm.id DESC
            LIMIT 300";
$listRes = mysqli_query($conn, $listSql);
if ($listRes) {
    while ($row = mysqli_fetch_assoc($listRes)) {
        $rows[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Chat Audit - UMU Internship</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="css/modern-design.css?v=20260515a"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <style>
        .audit-toolbar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px; }
        .audit-toolbar .field { min-width:220px; flex:1 1 220px; }
        .audit-stats { display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:12px; margin-bottom:16px; }
        .audit-stat { background:#fff; border:1px solid #e5edf4; border-radius:12px; padding:14px; }
        .audit-num { font-size:24px; font-weight:800; color:#0f172a; }
        .audit-label { font-size:12px; text-transform:uppercase; color:#64748b; }
        .audit-table { width:100%; border-collapse:collapse; font-size:13px; }
        .audit-table th, .audit-table td { padding:10px 8px; border-bottom:1px solid #e8edf4; text-align:left; vertical-align:top; }
        .message-snippet { max-width:460px; white-space:pre-wrap; word-break:break-word; }
    </style>
</head>
<body>
<div class="main-container">
    <?php include('constants/header-modern.php'); ?>
    <?php include('constants/admin.php'); ?>

    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Chat Audit</h1>
            <p class="page-subtitle">Review chat conversations across all system users.</p>
        </div>

        <div class="audit-stats">
            <div class="audit-stat"><div class="audit-num"><?php echo number_format($summary['messages']); ?></div><div class="audit-label">Messages</div></div>
            <div class="audit-stat"><div class="audit-num"><?php echo number_format($summary['participants']); ?></div><div class="audit-label">Participants</div></div>
        </div>

        <div class="content-card">
            <form class="audit-toolbar" method="get" action="admin-chat-audit.php">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                <div class="field">
                    <label for="user_id"><strong>User</strong></label>
                    <select id="user_id" name="user_id" class="form-control">
                        <option value="">All users</option>
                        <?php foreach ($allUsers as $user): ?>
                            <option value="<?php echo htmlspecialchars($user['id']); ?>" <?php echo $userFilter === $user['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($user['label'].' ('.$user['designation'].')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="peer_id"><strong>Peer</strong></label>
                    <select id="peer_id" name="peer_id" class="form-control">
                        <option value="">Any peer</option>
                        <?php foreach ($allUsers as $user): ?>
                            <option value="<?php echo htmlspecialchars($user['id']); ?>" <?php echo $peerFilter === $user['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($user['label'].' ('.$user['designation'].')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field" style="display:flex; align-items:flex-end; gap:10px;">
                    <button class="btn-login" type="submit"><i class="fas fa-search"></i> Filter</button>
                    <a class="btn-login" style="text-decoration:none; display:inline-flex; align-items:center;" href="admin-chat-audit.php?id=<?php echo urlencode($id); ?>"><i class="fas fa-rotate"></i>&nbsp;Reset</a>
                </div>
            </form>

            <div style="overflow:auto;">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Sender</th>
                            <th>Recipient</th>
                            <th>Message</th>
                            <th>Read</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rows) === 0): ?>
                            <tr><td colspan="5">No chat messages found for the selected filters.</td></tr>
                        <?php else: ?>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars((string)$row['created_at']); ?></td>
                                    <td><?php echo htmlspecialchars(isset($userMap[(string)$row['sender_id']]) ? $userMap[(string)$row['sender_id']] : (string)$row['sender_id']); ?></td>
                                    <td><?php echo htmlspecialchars(isset($userMap[(string)$row['recipient_id']]) ? $userMap[(string)$row['recipient_id']] : (string)$row['recipient_id']); ?></td>
                                    <td class="message-snippet"><?php echo nl2br(htmlspecialchars((string)$row['message_text'])); ?></td>
                                    <td><?php echo htmlspecialchars(trim((string)$row['read_at']) !== '' ? (string)$row['read_at'] : 'Unread'); ?></td>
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
