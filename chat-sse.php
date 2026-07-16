<?php
/**
 * chat-sse.php — Server-Sent Events stream for real-time chat messages.
 * Browser connects here when a conversation is open; messages are pushed
 * without any client polling.
 *
 * Query params:
 *   with       = peer user ID
 *   last_id    = last message ID the client already has (0 if fresh)
 *   csrf_token = session CSRF token
 */

require_once(__DIR__ . '/constants/session-init.php');
include('dbconfig.php');

/* ── Auth ─────────────────────────────────────────────────────────────── */
if (!isset($_SESSION['id']) || trim((string)$_SESSION['id']) === '') {
    http_response_code(401);
    exit;
}

$selfId = trim((string)$_SESSION['id']);

/* ── Role check: field supervisors excluded from chat ─────────────────── */
$selfRole = isset($_SESSION['designation']) ? strtolower(trim((string)$_SESSION['designation'])) : '';
if ($selfRole === '' && isset($conn) && $conn instanceof mysqli) {
    $selfSafe2 = mysqli_real_escape_string($conn, $selfId);
    $rr = mysqli_query($conn, "SELECT designation FROM user WHERE user_id = '$selfSafe2' LIMIT 1");
    if ($rr && ($rrow = mysqli_fetch_assoc($rr))) {
        $selfRole = strtolower(trim((string)$rrow['designation']));
        $_SESSION['designation'] = $selfRole;
    }
}
if ($selfRole === 'fieldsupervisor') {
    http_response_code(403);
    exit;
}

/* ── CSRF ─────────────────────────────────────────────────────────────── */
$sessionToken  = isset($_SESSION['chat_csrf_token']) ? (string)$_SESSION['chat_csrf_token'] : '';
$requestToken  = isset($_GET['csrf_token']) ? (string)$_GET['csrf_token'] : '';
if ($sessionToken === '' || $requestToken === '' || !hash_equals($sessionToken, $requestToken)) {
    http_response_code(403);
    exit;
}

/* ── Peer validation ──────────────────────────────────────────────────── */
$peerId = isset($_GET['with']) ? trim((string)$_GET['with']) : '';
if ($peerId === '' || $peerId === $selfId) {
    http_response_code(400);
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_errno) {
    http_response_code(500);
    exit;
}

$peerSafe = mysqli_real_escape_string($conn, $peerId);
$peerRes  = mysqli_query($conn,
    "SELECT user_id FROM user WHERE user_id = '$peerSafe'
     AND IFNULL(account_status,'active') <> 'deleted' LIMIT 1");
if (!$peerRes || mysqli_num_rows($peerRes) !== 1) {
    http_response_code(404);
    exit;
}

$lastId   = isset($_GET['last_id']) ? max(0, (int)$_GET['last_id']) : 0;
$selfSafe = mysqli_real_escape_string($conn, $selfId);

/* ── SSE headers ──────────────────────────────────────────────────────── */
header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Accel-Buffering: no');   // nginx: disable proxy buffering
header('X-Content-Type-Options: nosniff');

// Disable gzip so chunks are flushed immediately
if (function_exists('apache_setenv')) {
    apache_setenv('no-gzip', '1');
}
@ini_set('zlib.output_compression', '0');
@ini_set('output_buffering', '0');
@ini_set('implicit_flush', '1');

// Release session lock so other requests are not blocked while we stream
session_write_close();

/* ── Helper ───────────────────────────────────────────────────────────── */
function sseSend($data, $eventType = 'message') {
    echo "event: " . $eventType . "\n";
    echo "data: " . json_encode($data) . "\n\n";
    if (ob_get_level() > 0) {
        ob_flush();
    }
    flush();
}

/* ── Stream loop ──────────────────────────────────────────────────────── */
$maxRunSeconds = 55;   // reconnect before PHP/nginx timeouts hit
$pollMs        = 800;  // ms between DB polls (sub-second for near-instant feel)
$startTime     = time();
$sent          = false;

while (true) {
    if (connection_aborted()) {
        break;
    }
    if ((time() - $startTime) >= $maxRunSeconds) {
        sseSend(array('reconnect' => true), 'control');
        break;
    }

    // Mark incoming messages as read
    mysqli_query($conn,
        "UPDATE chat_messages SET read_at = NOW()
         WHERE sender_id = '$peerSafe' AND recipient_id = '$selfSafe'
           AND read_at IS NULL");

    // Fetch messages newer than $lastId in this thread
    $sql = "SELECT id, sender_id, message_text, created_at, read_at
            FROM chat_messages
            WHERE id > $lastId
              AND (
                    (sender_id = '$selfSafe' AND recipient_id = '$peerSafe')
                 OR (sender_id = '$peerSafe' AND recipient_id = '$selfSafe')
                  )
            ORDER BY id ASC
            LIMIT 50";

    $res = mysqli_query($conn, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $msgId = (int)$row['id'];
            if ($msgId > $lastId) {
                $lastId = $msgId;
            }
            sseSend(array(
                'id'           => $msgId,
                'sender_id'    => (string)$row['sender_id'],
                'message_text' => (string)$row['message_text'],
                'created_at'   => (string)$row['created_at'],
                'read_at'      => $row['read_at'] !== null ? (string)$row['read_at'] : null,
                'is_mine'      => ((string)$row['sender_id'] === $selfId),
                'is_read'      => ($row['read_at'] !== null)
            ), 'msg');
            $sent = true;
        }
    }

    // Send a heartbeat every ~10 polls so the connection stays alive
    static $heartbeatCount = 0;
    $heartbeatCount++;
    if ($heartbeatCount % 13 === 0) {
        echo ": heartbeat\n\n";
        if (ob_get_level() > 0) {
            ob_flush();
        }
        flush();
    }

    usleep($pollMs * 1000);
}
