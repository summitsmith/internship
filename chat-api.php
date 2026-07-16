<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

function chatJson($payload, $statusCode = 200) {
    if (ob_get_length() > 0) {
        ob_clean();
    }
    // Some environments replace non-200 responses with HTML error pages.
    // Keep HTTP 200 and return structured error payload instead.
    if (isset($payload['ok']) && $payload['ok'] === false && !isset($payload['status'])) {
        $payload['status'] = (int)$statusCode;
    }
    http_response_code(200);
    echo json_encode($payload);
    exit;
}

set_exception_handler(function ($ex) {
    chatJson(array(
        'ok' => false,
        'error' => 'Unexpected server error'
    ), 500);
});

register_shutdown_function(function () {
    $lastError = error_get_last();
    if (!$lastError) {
        return;
    }
    $fatalTypes = array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR);
    if (!in_array($lastError['type'], $fatalTypes, true)) {
        return;
    }
    chatJson(array(
        'ok' => false,
        'error' => 'Fatal server error'
    ), 500);
});

require_once(__DIR__ . '/constants/session-init.php');
include('dbconfig.php');

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_errno) {
    chatJson(array('ok' => false, 'error' => 'Database connection failed'), 500);
}

if (!isset($_SESSION['id']) || trim((string)$_SESSION['id']) === '') {
    chatJson(array('ok' => false, 'error' => 'Unauthorized'), 401);
}

if (empty($_SESSION['chat_csrf_token'])) {
    try {
        $_SESSION['chat_csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        $_SESSION['chat_csrf_token'] = hash('sha256', session_id().microtime(true).mt_rand());
    }
}

function chatRequireCsrfToken() {
    $sessionToken = isset($_SESSION['chat_csrf_token']) ? (string)$_SESSION['chat_csrf_token'] : '';
    $requestToken = '';
    if (isset($_POST['csrf_token'])) {
        $requestToken = (string)$_POST['csrf_token'];
    } elseif (isset($_GET['csrf_token'])) {
        $requestToken = (string)$_GET['csrf_token'];
    }
    if ($sessionToken === '' || $requestToken === '' || !hash_equals($sessionToken, $requestToken)) {
        chatJson(array('ok' => false, 'error' => 'Invalid security token. Refresh and try again.'), 403);
    }
}

$selfId = trim((string)$_SESSION['id']);
$selfRole = isset($_SESSION['designation']) ? strtolower(trim((string)$_SESSION['designation'])) : '';
if ($selfRole === '') {
    $selfSafe = mysqli_real_escape_string($conn, $selfId);
    $roleRes = mysqli_query($conn, "SELECT designation FROM user WHERE user_id = '$selfSafe' LIMIT 1");
    if ($roleRes && ($roleRow = mysqli_fetch_assoc($roleRes))) {
        $selfRole = strtolower(trim((string)$roleRow['designation']));
        $_SESSION['designation'] = $selfRole;
    }
}

if ($selfRole === 'fieldsupervisor') {
    chatJson(array('ok' => false, 'error' => 'Chat is not available for field supervisors.'), 403);
}

if (!mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `chat_messages` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4")) {
    chatJson(array('ok' => false, 'error' => 'Could not prepare chat table'), 500);
}

function chatResolveUserMeta($conn, $userId, $designation, $username) {
    $name = trim((string)$username);
    $email = trim((string)$username);
    $safeUserId = mysqli_real_escape_string($conn, $userId);
    $designation = strtolower(trim((string)$designation));

    if ($designation === 'student') {
        $sql = "SELECT fname, lname, email FROM student WHERE student_id = '$safeUserId' LIMIT 1";
        $res = mysqli_query($conn, $sql);
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $candidateName = trim(((string)$row['fname']).' '.((string)$row['lname']));
            if ($candidateName !== '') {
                $name = $candidateName;
            }
            $candidateEmail = trim((string)$row['email']);
            if ($candidateEmail !== '') {
                $email = $candidateEmail;
            }
        }
    } elseif ($designation === 'universitysupervisor') {
        $sql = "SELECT fname, lname, email FROM universitysupervisor WHERE univ_supervisor_id = '$safeUserId' LIMIT 1";
        $res = mysqli_query($conn, $sql);
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $candidateName = trim(((string)$row['fname']).' '.((string)$row['lname']));
            if ($candidateName !== '') {
                $name = $candidateName;
            }
            $candidateEmail = trim((string)$row['email']);
            if ($candidateEmail !== '') {
                $email = $candidateEmail;
            }
        }
    } elseif ($designation === 'fieldsupervisor') {
        $sql = "SELECT fname, lname, email FROM fieldsupervisor WHERE f_supervisor_id = '$safeUserId' LIMIT 1";
        $res = mysqli_query($conn, $sql);
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $candidateName = trim(((string)$row['fname']).' '.((string)$row['lname']));
            if ($candidateName !== '') {
                $name = $candidateName;
            }
            $candidateEmail = trim((string)$row['email']);
            if ($candidateEmail !== '') {
                $email = $candidateEmail;
            }
        }
    }

    return array(
        'id' => (string)$userId,
        'role' => $designation,
        'name' => $name !== '' ? $name : (string)$userId,
        'email' => $email,
        'label' => ($name !== '' ? $name : (string)$userId).' ('.($designation !== '' ? $designation : 'user').')'
    );
}

$action = isset($_REQUEST['action']) ? trim((string)$_REQUEST['action']) : '';
if ($action === '') {
    chatJson(array('ok' => false, 'error' => 'Missing action'), 400);
}

if ($action === 'users') {
    $users = array();
    $usersById = array();
    $unreadMap = array();
    $unreadPreviewMap = array();
    $lastMessageMap = array();
    $totalUnread = 0;

    $unreadSql = "SELECT sender_id, message_text, created_at
                  FROM chat_messages
                  WHERE recipient_id = '".mysqli_real_escape_string($conn, $selfId)."'
                    AND read_at IS NULL
                  ORDER BY id DESC
                  LIMIT 500";
    $unreadRes = mysqli_query($conn, $unreadSql);
    if ($unreadRes) {
        while ($unreadRow = mysqli_fetch_assoc($unreadRes)) {
            $senderId = (string)$unreadRow['sender_id'];
            if (!isset($unreadMap[$senderId])) {
                $unreadMap[$senderId] = 0;
            }
            $unreadMap[$senderId]++;
            $totalUnread++;

            if (!isset($unreadPreviewMap[$senderId])) {
                $unreadPreviewMap[$senderId] = array(
                    'message_text' => (string)$unreadRow['message_text'],
                    'created_at' => (string)$unreadRow['created_at']
                );
            }
        }
    }

    $recentSql = "SELECT sender_id, recipient_id, message_text, created_at
                  FROM chat_messages
                  WHERE sender_id = '".mysqli_real_escape_string($conn, $selfId)."'
                     OR recipient_id = '".mysqli_real_escape_string($conn, $selfId)."'
                  ORDER BY id DESC
                  LIMIT 1000";
    $recentRes = mysqli_query($conn, $recentSql);
    if ($recentRes) {
        while ($recentRow = mysqli_fetch_assoc($recentRes)) {
            $senderId = (string)$recentRow['sender_id'];
            $recipientId = (string)$recentRow['recipient_id'];
            $otherId = $senderId === $selfId ? $recipientId : $senderId;
            if ($otherId === '') {
                continue;
            }
            if (!isset($lastMessageMap[$otherId])) {
                $lastMessageMap[$otherId] = array(
                    'message_text' => (string)$recentRow['message_text'],
                    'created_at' => (string)$recentRow['created_at'],
                    'is_mine' => ($senderId === $selfId)
                );
            }
        }
    }

    $sql = "SELECT user_id, username, designation, IFNULL(account_status, 'active') AS account_status
            FROM user
            WHERE user_id <> '".mysqli_real_escape_string($conn, $selfId)."'
              AND IFNULL(account_status, 'active') <> 'deleted'
              AND LOWER(TRIM(designation)) <> 'fieldsupervisor'
            ORDER BY designation ASC, username ASC, user_id ASC";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        chatJson(array('ok' => false, 'error' => 'Could not load users'), 500);
    }
    while ($row = mysqli_fetch_assoc($res)) {
        $meta = chatResolveUserMeta($conn, (string)$row['user_id'], (string)$row['designation'], (string)$row['username']);
        $meta['unread_count'] = isset($unreadMap[$meta['id']]) ? (int)$unreadMap[$meta['id']] : 0;
        $meta['last_message'] = isset($lastMessageMap[$meta['id']]) ? (string)$lastMessageMap[$meta['id']]['message_text'] : '';
        $meta['last_message_at'] = isset($lastMessageMap[$meta['id']]) ? (string)$lastMessageMap[$meta['id']]['created_at'] : '';
        $meta['last_message_is_mine'] = isset($lastMessageMap[$meta['id']]) ? (bool)$lastMessageMap[$meta['id']]['is_mine'] : false;
        $users[] = $meta;
        $usersById[$meta['id']] = $meta;
    }

    usort($users, function ($left, $right) {
        $leftLast = isset($left['last_message_at']) ? (string)$left['last_message_at'] : '';
        $rightLast = isset($right['last_message_at']) ? (string)$right['last_message_at'] : '';
        $leftUnread = isset($left['unread_count']) ? (int)$left['unread_count'] : 0;
        $rightUnread = isset($right['unread_count']) ? (int)$right['unread_count'] : 0;
        if ($leftLast !== $rightLast) {
            return strcmp($rightLast, $leftLast);
        }
        if ($leftUnread !== $rightUnread) {
            return $rightUnread <=> $leftUnread;
        }
        return strcasecmp((string)$left['label'], (string)$right['label']);
    });

    $unreadThreads = array();
    foreach ($unreadPreviewMap as $senderId => $preview) {
        if (!isset($usersById[$senderId])) {
            continue;
        }
        $meta = $usersById[$senderId];
        $unreadThreads[] = array(
            'id' => $meta['id'],
            'role' => $meta['role'],
            'name' => $meta['name'],
            'email' => $meta['email'],
            'label' => $meta['label'],
            'unread_count' => isset($unreadMap[$senderId]) ? (int)$unreadMap[$senderId] : 0,
            'last_unread_message' => (string)$preview['message_text'],
            'last_unread_at' => (string)$preview['created_at']
        );
    }

    usort($unreadThreads, function ($left, $right) {
        return strcmp((string)$right['last_unread_at'], (string)$left['last_unread_at']);
    });

    chatJson(array('ok' => true, 'users' => $users, 'total_unread' => $totalUnread, 'unread_threads' => $unreadThreads));
}

if ($action === 'thread') {
    chatRequireCsrfToken();

    $otherId = isset($_GET['with']) ? trim((string)$_GET['with']) : '';
    if ($otherId === '') {
        chatJson(array('ok' => false, 'error' => 'Missing user'), 400);
    }

    $otherSafe = mysqli_real_escape_string($conn, $otherId);
    $otherRes = mysqli_query($conn, "SELECT user_id FROM user WHERE user_id = '$otherSafe' AND IFNULL(account_status, 'active') <> 'deleted' LIMIT 1");
    if (!$otherRes || mysqli_num_rows($otherRes) !== 1) {
        chatJson(array('ok' => false, 'error' => 'User not found'), 404);
    }

    $selfSafe = mysqli_real_escape_string($conn, $selfId);
    $messages = array();
     $sql = "SELECT id, sender_id, recipient_id, message_text, created_at, read_at
            FROM chat_messages
            WHERE (sender_id = '$selfSafe' AND recipient_id = '$otherSafe')
               OR (sender_id = '$otherSafe' AND recipient_id = '$selfSafe')
            ORDER BY id ASC
            LIMIT 200";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        chatJson(array('ok' => false, 'error' => 'Could not load thread'), 500);
    }
    while ($row = mysqli_fetch_assoc($res)) {
        $messages[] = array(
            'id' => (int)$row['id'],
            'sender_id' => (string)$row['sender_id'],
            'recipient_id' => (string)$row['recipient_id'],
            'message_text' => (string)$row['message_text'],
            'created_at' => (string)$row['created_at'],
            'read_at' => $row['read_at'] !== null ? (string)$row['read_at'] : null,
            'is_mine' => ((string)$row['sender_id'] === $selfId),
            'is_read' => ($row['read_at'] !== null)
        );
    }

    $markSql = "UPDATE chat_messages
                SET read_at = NOW()
                WHERE sender_id = '$otherSafe' AND recipient_id = '$selfSafe' AND read_at IS NULL";
    mysqli_query($conn, $markSql);

    chatJson(array('ok' => true, 'messages' => $messages));
}

if ($action === 'send') {
    chatRequireCsrfToken();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        chatJson(array('ok' => false, 'error' => 'Invalid method'), 405);
    }

    $recipientId = isset($_POST['recipient_id']) ? trim((string)$_POST['recipient_id']) : '';
    $messageText = trim((string)(isset($_POST['message_text']) ? $_POST['message_text'] : ''));
    if ($recipientId === '' || $messageText === '') {
        chatJson(array('ok' => false, 'error' => 'Recipient and message are required'), 400);
    }
    if (mb_strlen($messageText) > 4000) {
        chatJson(array('ok' => false, 'error' => 'Message is too long'), 400);
    }

    $recipientSafe = mysqli_real_escape_string($conn, $recipientId);
    $recipientRes = mysqli_query($conn, "SELECT user_id FROM user WHERE user_id = '$recipientSafe' AND IFNULL(account_status, 'active') <> 'deleted' LIMIT 1");
    if (!$recipientRes || mysqli_num_rows($recipientRes) !== 1) {
        chatJson(array('ok' => false, 'error' => 'Recipient not found'), 404);
    }

    $insertSql = "INSERT INTO chat_messages (sender_id, recipient_id, message_text)
                  VALUES ('".mysqli_real_escape_string($conn, $selfId)."', '$recipientSafe', '".mysqli_real_escape_string($conn, $messageText)."')";
    if (!mysqli_query($conn, $insertSql)) {
        chatJson(array('ok' => false, 'error' => 'Could not send message'), 500);
    }

    chatJson(array(
        'ok' => true,
        'message' => array(
            'id' => (int)mysqli_insert_id($conn),
            'sender_id' => $selfId,
            'recipient_id' => $recipientId,
            'message_text' => $messageText,
            'created_at' => date('Y-m-d H:i:s'),
            'is_mine' => true
        )
    ));
}

chatJson(array('ok' => false, 'error' => 'Unsupported action'), 400);
