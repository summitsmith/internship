<?php
require_once(__DIR__ . '/constants/session-init.php');
include('dbconfig.php');
require_once(__DIR__ . '/constants/account-setup-email.php');

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : (isset($_SESSION['id']) ? trim((string)$_SESSION['id']) : '');
if ($id === '') {
    header('Location:index.php');
    exit;
}
$_SESSION['id'] = $id;

$role = isset($_SESSION['designation']) ? strtolower(trim((string)$_SESSION['designation'])) : '';
if ($role === '') {
    $idSafe = mysqli_real_escape_string($conn, $id);
    $roleSql = "SELECT designation FROM user WHERE user_id = '".$idSafe."' LIMIT 1";
    $roleRes = mysqli_query($conn, $roleSql);
    if ($roleRes && ($roleRow = mysqli_fetch_assoc($roleRes))) {
        $role = strtolower(trim((string)$roleRow['designation']));
        $_SESSION['designation'] = $role;
    }
}

if ($role !== 'student' && $role !== 'universitysupervisor') {
    header('Location:index.php');
    exit;
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `message_log` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `sender_id` VARCHAR(50) NOT NULL,
    `sender_role` VARCHAR(40) NOT NULL,
    `sender_name` VARCHAR(120) DEFAULT NULL,
    `sender_email` VARCHAR(160) DEFAULT NULL,
    `recipient_id` VARCHAR(50) DEFAULT NULL,
    `recipient_role` VARCHAR(40) DEFAULT NULL,
    `recipient_name` VARCHAR(120) DEFAULT NULL,
    `recipient_email` VARCHAR(160) DEFAULT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `message_body` TEXT NOT NULL,
    `delivery_status` VARCHAR(20) NOT NULL DEFAULT 'failed',
    `error_message` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_message_log_sender` (`sender_id`),
    KEY `idx_message_log_recipient` (`recipient_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$flashType = '';
$flashMessage = '';

$senderName = '';
$senderEmail = '';
$recipientName = '';
$recipientEmail = '';
$recipientId = '';
$studentsForSupervisor = array();
$canSend = true;
$historyRows = array();
$recipientMode = 'single';
$validBulkRecipientCount = 0;

if ($role === 'student') {
    $studentSql = "SELECT s.student_id, s.fname, s.lname, s.email, s.univ_supervisor_id,
                          us.fname AS us_fname, us.lname AS us_lname, us.email AS us_email
                   FROM student s
                   LEFT JOIN universitysupervisor us ON us.univ_supervisor_id = s.univ_supervisor_id
                   WHERE s.student_id = '".mysqli_real_escape_string($conn, $id)."'
                   LIMIT 1";
    $studentRes = mysqli_query($conn, $studentSql);
    if ($studentRes && ($row = mysqli_fetch_assoc($studentRes))) {
        $senderName = trim(((string)$row['fname']).' '.((string)$row['lname']));
        $senderEmail = trim((string)$row['email']);
        $recipientId = trim((string)$row['univ_supervisor_id']);
        $recipientName = trim(((string)$row['us_fname']).' '.((string)$row['us_lname']));
        $recipientEmail = trim((string)$row['us_email']);
    }
} else {
    $supervisorSql = "SELECT univ_supervisor_id, fname, lname, email
                      FROM universitysupervisor
                      WHERE univ_supervisor_id = '".mysqli_real_escape_string($conn, $id)."'
                      LIMIT 1";
    $supervisorRes = mysqli_query($conn, $supervisorSql);
    if ($supervisorRes && ($sup = mysqli_fetch_assoc($supervisorRes))) {
        $senderName = trim(((string)$sup['fname']).' '.((string)$sup['lname']));
        $senderEmail = trim((string)$sup['email']);
    }

    $studentsSql = "SELECT student_id, fname, lname, email
                    FROM student
                    WHERE univ_supervisor_id = '".mysqli_real_escape_string($conn, $id)."'
                    ORDER BY student_id ASC";
    $studentsRes = mysqli_query($conn, $studentsSql);
    if ($studentsRes) {
        while ($student = mysqli_fetch_assoc($studentsRes)) {
            $studentsForSupervisor[] = $student;
            $candidateEmail = trim((string)(isset($student['email']) ? $student['email'] : ''));
            if ($candidateEmail !== '' && filter_var($candidateEmail, FILTER_VALIDATE_EMAIL)) {
                $validBulkRecipientCount++;
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim((string)(isset($_POST['subject']) ? $_POST['subject'] : ''));
    $message = trim((string)(isset($_POST['message']) ? $_POST['message'] : ''));

    if ($role === 'universitysupervisor') {
        $postedRecipientMode = trim((string)(isset($_POST['recipient_mode']) ? $_POST['recipient_mode'] : 'single'));
        $recipientMode = ($postedRecipientMode === 'all') ? 'all' : 'single';

        if ($recipientMode === 'single') {
            $postedStudentId = trim((string)(isset($_POST['student_id']) ? $_POST['student_id'] : ''));
            if ($postedStudentId !== '') {
                $studentCheckSql = "SELECT student_id, fname, lname, email
                                    FROM student
                                    WHERE student_id = '".mysqli_real_escape_string($conn, $postedStudentId)."'
                                      AND univ_supervisor_id = '".mysqli_real_escape_string($conn, $id)."'
                                    LIMIT 1";
                $studentCheckRes = mysqli_query($conn, $studentCheckSql);
                if ($studentCheckRes && ($picked = mysqli_fetch_assoc($studentCheckRes))) {
                    $recipientId = trim((string)$picked['student_id']);
                    $recipientName = trim(((string)$picked['fname']).' '.((string)$picked['lname']));
                    $recipientEmail = trim((string)$picked['email']);
                }
            }
        }
    }

    if ($subject === '' || $message === '') {
        $flashType = 'danger';
        $flashMessage = 'Please provide both subject and message body.';
    } elseif ($role === 'universitysupervisor' && $recipientMode === 'all' && count($studentsForSupervisor) === 0) {
        $flashType = 'danger';
        $flashMessage = 'No students available for bulk messaging.';
    } elseif (($role !== 'universitysupervisor' || $recipientMode === 'single') && ($recipientEmail === '' || !filter_var($recipientEmail, FILTER_VALIDATE_EMAIL))) {
        $flashType = 'danger';
        $flashMessage = 'Recipient email is missing or invalid.';
    } elseif ($senderEmail === '' || !filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
        $flashType = 'danger';
        $flashMessage = 'Your email address is missing or invalid in the account profile.';
    } elseif (!umuEnsureMailerAvailable()) {
        $flashType = 'danger';
        $flashMessage = 'Email service is not available right now.';
    } else {
        $safeSenderName = $senderName !== '' ? $senderName : $id;
        $title = ($role === 'student') ? 'Student Message' : 'University Supervisor Message';

        $recipientRole = ($role === 'student') ? 'universitysupervisor' : 'student';
        $sendTargets = array();

        if ($role === 'universitysupervisor' && $recipientMode === 'all') {
            foreach ($studentsForSupervisor as $student) {
                $targetEmail = trim((string)(isset($student['email']) ? $student['email'] : ''));
                if ($targetEmail === '' || !filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }
                $sendTargets[] = array(
                    'id' => trim((string)(isset($student['student_id']) ? $student['student_id'] : '')),
                    'name' => trim(((string)(isset($student['fname']) ? $student['fname'] : '')).' '.((string)(isset($student['lname']) ? $student['lname'] : ''))),
                    'email' => $targetEmail
                );
            }
        } else {
            $sendTargets[] = array(
                'id' => $recipientId,
                'name' => $recipientName,
                'email' => $recipientEmail
            );
        }

        if (count($sendTargets) === 0) {
            $flashType = 'danger';
            $flashMessage = 'No valid recipient emails found for this send action.';
        } else {

            $sentCount = 0;
            $failedCount = 0;

            $batchSize = 50;
            $targetBatches = array_chunk($sendTargets, $batchSize);
            $batchCount = count($targetBatches);

            foreach ($targetBatches as $batchIndex => $targetsBatch) {
                foreach ($targetsBatch as $target) {
                    $targetId = trim((string)$target['id']);
                    $targetName = trim((string)$target['name']);
                    $targetEmail = trim((string)$target['email']);
                    $safeRecipientName = $targetName !== '' ? $targetName : $targetId;

                    $intro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($safeRecipientName, ENT_QUOTES, 'UTF-8').'</strong>,</p>'
                        .'<p style="margin:0;">You have received a message via the UMU Internship System.</p>';

                    $messageHtml = '<div style="margin-top:12px; padding:12px; border:1px solid #dbe3ef; border-radius:8px; background:#f8fbff;">'
                        .nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'))
                        .'</div>';

                    $body = umuBuildEmailTemplate(
                        $title,
                        $intro.$messageHtml,
                        array(
                            'From' => $safeSenderName,
                            'Sender Email' => $senderEmail,
                            'Role' => ($role === 'student' ? 'Student' : 'University Supervisor')
                        ),
                        '',
                        '',
                        '<p style="margin:0;">Reply directly to this email to contact the sender.</p>'
                    );

                    $mail = new \PHPMailer\PHPMailer\PHPMailer();
                    configureSmtpMailer($mail);
                    $mail->AddAddress($targetEmail, $safeRecipientName);
                    $mail->AddReplyTo($senderEmail, $safeSenderName);
                    $mail->WordWrap = 50;
                    $mail->IsHTML(true);
                    $mail->Subject = umuEmailSubject($subject);
                    $mail->Body = $body;
                    $mail->AltBody = "Message from {$safeSenderName} ({$senderEmail}):\n\n{$message}\n\nReply to: {$senderEmail}";

                    $deliveryStatus = 'failed';
                    $mailError = '';
                    if ($mail->Send()) {
                        $deliveryStatus = 'sent';
                        $sentCount++;
                    } else {
                        $mailError = trim((string)$mail->ErrorInfo);
                        $failedCount++;
                    }

                    $logSql = "INSERT INTO message_log
                        (sender_id, sender_role, sender_name, sender_email, recipient_id, recipient_role, recipient_name, recipient_email, subject, message_body, delivery_status, error_message)
                        VALUES
                        ('".mysqli_real_escape_string($conn, $id)."',
                         '".mysqli_real_escape_string($conn, $role)."',
                         '".mysqli_real_escape_string($conn, $safeSenderName)."',
                         '".mysqli_real_escape_string($conn, $senderEmail)."',
                         '".mysqli_real_escape_string($conn, $targetId)."',
                         '".mysqli_real_escape_string($conn, $recipientRole)."',
                         '".mysqli_real_escape_string($conn, $safeRecipientName)."',
                         '".mysqli_real_escape_string($conn, $targetEmail)."',
                         '".mysqli_real_escape_string($conn, $subject)."',
                         '".mysqli_real_escape_string($conn, $message)."',
                         '".mysqli_real_escape_string($conn, $deliveryStatus)."',
                         '".mysqli_real_escape_string($conn, $mailError)."')";
                    mysqli_query($conn, $logSql);
                }

                // Small pause between batches to reduce SMTP throttling risk.
                if ($role === 'universitysupervisor' && $recipientMode === 'all' && $batchCount > 1 && $batchIndex < ($batchCount - 1)) {
                    usleep(120000);
                }
            }

            if ($sentCount > 0 && $failedCount === 0) {
                $flashType = 'success';
                if ($role === 'universitysupervisor' && $recipientMode === 'all') {
                    $flashMessage = 'Bulk message sent successfully to '.$sentCount.' students.';
                } else {
                    $flashMessage = 'Message sent successfully.';
                }
            } elseif ($sentCount > 0 && $failedCount > 0) {
                $flashType = 'danger';
                $flashMessage = 'Completed with partial success: '.$sentCount.' sent, '.$failedCount.' failed.';
            } else {
                $flashType = 'danger';
                $flashMessage = 'Message could not be sent right now. Please try again.';
            }
        }
    }
}

if ($role === 'student' && ($recipientId === '' || $recipientEmail === '' || !filter_var($recipientEmail, FILTER_VALIDATE_EMAIL))) {
    $canSend = false;
}
if ($role === 'universitysupervisor' && count($studentsForSupervisor) === 0) {
    $canSend = false;
}

$historySql = "SELECT sender_id, sender_role, sender_name, recipient_id, recipient_role, recipient_name, subject, delivery_status, created_at
               FROM message_log
               WHERE sender_id = '".mysqli_real_escape_string($conn, $id)."'
                  OR recipient_id = '".mysqli_real_escape_string($conn, $id)."'
               ORDER BY id DESC
               LIMIT 20";
$historyRes = mysqli_query($conn, $historySql);
if ($historyRes) {
    while ($entry = mysqli_fetch_assoc($historyRes)) {
        $historyRows[] = $entry;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>University and Student Messages</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="css/modern-design.css?v=20260515a"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <style>
        .message-card {
            background: #ffffff;
            border: 1px solid #e1e5eb;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
        }
        .message-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }
        .message-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 10px;
            margin-bottom: 10px;
        }
        .meta-item {
            background: #f7f9fc;
            border: 1px solid #e6ecf4;
            border-radius: 8px;
            padding: 10px;
        }
        .meta-label {
            font-size: 12px;
            color: #6b7e99;
            text-transform: uppercase;
        }
        .meta-value {
            font-size: 14px;
            color: #1a2332;
            font-weight: 600;
            margin-top: 3px;
            word-break: break-word;
        }
        .form-control {
            width: 100%;
            border: 1px solid #ccd5e3;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
        }
        textarea.form-control {
            min-height: 180px;
            resize: vertical;
        }
        .btn-send {
            background: #1f6feb;
            color: #fff;
            border: 0;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-send:hover {
            background: #1859bb;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 12px;
            padding: 11px 12px;
            font-weight: 600;
        }
        .alert-success {
            background: #e8f6ed;
            border: 1px solid #b8e3c4;
            color: #1e6b34;
        }
        .alert-danger {
            background: #fdebec;
            border: 1px solid #f2c3c7;
            color: #9f2f39;
        }
        .help-note {
            font-size: 12px;
            color: #6b7e99;
            margin-top: 8px;
        }
        .history-card {
            margin-top: 16px;
            background: #ffffff;
            border: 1px solid #e1e5eb;
            border-radius: 12px;
            padding: 14px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
        }
        .history-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .history-table th,
        .history-table td {
            border-bottom: 1px solid #edf1f6;
            text-align: left;
            padding: 8px 6px;
            vertical-align: top;
        }
        .history-status-sent {
            color: #1e6b34;
            font-weight: 700;
        }
        .history-status-failed {
            color: #9f2f39;
            font-weight: 700;
        }
        .recipient-preview {
            margin-top: 6px;
            font-size: 12px;
            color: #1f5fa8;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <?php include('constants/header-modern.php'); ?>
        <?php include('constants/sidebar-modern.php'); ?>

        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Messages</h1>
                <p class="page-subtitle">Send email messages between students and university supervisors</p>
            </div>

            <div class="message-card">
                <?php if ($flashMessage !== '') { ?>
                    <div class="alert alert-<?php echo htmlspecialchars($flashType); ?>"><?php echo htmlspecialchars($flashMessage); ?></div>
                <?php } ?>

                <?php if (!$canSend) { ?>
                    <div class="alert alert-danger">
                        <?php if ($role === 'student') { ?>
                            You cannot send a message now because your university supervisor is not assigned or has no valid email.
                        <?php } else { ?>
                            You cannot send a message now because no students are allocated to you yet.
                        <?php } ?>
                    </div>
                <?php } ?>

                <div class="message-meta">
                    <div class="meta-item">
                        <div class="meta-label">From</div>
                        <div class="meta-value"><?php echo htmlspecialchars($senderName !== '' ? $senderName : $id); ?></div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Sender Email</div>
                        <div class="meta-value"><?php echo htmlspecialchars($senderEmail !== '' ? $senderEmail : 'Not set'); ?></div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Role</div>
                        <div class="meta-value"><?php echo htmlspecialchars($role === 'student' ? 'Student' : 'University Supervisor'); ?></div>
                    </div>
                </div>

                <form method="post" class="message-grid">
                    <?php if ($role === 'universitysupervisor') { ?>
                        <div>
                            <label for="recipient_mode"><strong>Send To</strong></label>
                            <select name="recipient_mode" id="recipient_mode" class="form-control" <?php echo !$canSend ? 'disabled' : ''; ?>>
                                <option value="single" <?php echo $recipientMode === 'single' ? 'selected' : ''; ?>>One student</option>
                                <option value="all" <?php echo $recipientMode === 'all' ? 'selected' : ''; ?>>All my students (bulk)</option>
                            </select>
                        </div>

                        <div>
                            <label for="student_id"><strong>Select Student</strong></label>
                            <select name="student_id" id="student_id" class="form-control" <?php echo (!$canSend || $recipientMode === 'all') ? 'disabled' : ''; ?>>
                                <option value="">Choose student</option>
                                <?php foreach ($studentsForSupervisor as $student):
                                    $sid = trim((string)$student['student_id']);
                                    $sname = trim(((string)$student['fname']).' '.((string)$student['lname']));
                                    $semail = trim((string)$student['email']);
                                    $selected = ($recipientId === $sid) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo htmlspecialchars($sid); ?>" <?php echo $selected; ?>>
                                        <?php echo htmlspecialchars($sid.' - '.$sname.' ('.$semail.')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="help-note">Switch to "All my students" to send this same message to every allocated student.</div>
                            <div class="recipient-preview" id="recipientPreview" data-total-valid="<?php echo (int)$validBulkRecipientCount; ?>"></div>
                        </div>
                    <?php } else { ?>
                        <div>
                            <label><strong>To</strong></label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars(($recipientName !== '' ? $recipientName : 'Not assigned').' ('.$recipientEmail.')'); ?>" readonly>
                        </div>
                    <?php } ?>

                    <div>
                        <label for="subject"><strong>Subject</strong></label>
                        <input type="text" id="subject" name="subject" class="form-control" maxlength="180" required <?php echo !$canSend ? 'disabled' : ''; ?> value="<?php echo isset($_POST['subject']) ? htmlspecialchars((string)$_POST['subject']) : ''; ?>">
                    </div>

                    <div>
                        <label for="message"><strong>Message</strong></label>
                        <textarea id="message" name="message" class="form-control" required <?php echo !$canSend ? 'disabled' : ''; ?>><?php echo isset($_POST['message']) ? htmlspecialchars((string)$_POST['message']) : ''; ?></textarea>
                    </div>

                    <div>
                        <button type="submit" class="btn-send" <?php echo !$canSend ? 'disabled' : ''; ?>><i class="fas fa-paper-plane"></i> Send Message</button>
                        <div class="help-note">Replies will go directly to the sender email shown above.</div>
                    </div>
                </form>
            </div>

            <div class="history-card">
                <h3 style="margin-top:0;">Recent Messages</h3>
                <div style="overflow:auto;">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Direction</th>
                                <th>Counterpart</th>
                                <th>Subject</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($historyRows) === 0) { ?>
                                <tr>
                                    <td colspan="5">No messages yet.</td>
                                </tr>
                            <?php } else {
                                foreach ($historyRows as $entry) {
                                    $isSentByMe = ((string)$entry['sender_id'] === (string)$id);
                                    $direction = $isSentByMe ? 'Sent' : 'Received';
                                    $counterpart = $isSentByMe ? (string)$entry['recipient_name'] : (string)$entry['sender_name'];
                                    if (trim($counterpart) === '') {
                                        $counterpart = $isSentByMe ? (string)$entry['recipient_id'] : (string)$entry['sender_id'];
                                    }
                                    $statusClass = ((string)$entry['delivery_status'] === 'sent') ? 'history-status-sent' : 'history-status-failed';
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars((string)$entry['created_at']); ?></td>
                                    <td><?php echo htmlspecialchars($direction); ?></td>
                                    <td><?php echo htmlspecialchars($counterpart); ?></td>
                                    <td><?php echo htmlspecialchars((string)$entry['subject']); ?></td>
                                    <td class="<?php echo $statusClass; ?>"><?php echo htmlspecialchars(strtoupper((string)$entry['delivery_status'])); ?></td>
                                </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
<script>
(function () {
    var roleIsUniversity = <?php echo $role === 'universitysupervisor' ? 'true' : 'false'; ?>;
    if (!roleIsUniversity) {
        return;
    }

    var form = document.querySelector('form.message-grid');
    var modeSelect = document.getElementById('recipient_mode');
    var studentSelect = document.getElementById('student_id');
    var preview = document.getElementById('recipientPreview');

    function refreshRecipientPreview() {
        if (!modeSelect || !studentSelect || !preview) {
            return;
        }

        var mode = modeSelect.value === 'all' ? 'all' : 'single';
        if (mode === 'all') {
            var total = parseInt(preview.getAttribute('data-total-valid') || '0', 10);
            studentSelect.disabled = true;
            preview.textContent = 'Bulk recipients: ' + total + ' student(s) with valid email';
        } else {
            studentSelect.disabled = false;
            preview.textContent = studentSelect.value ? 'Single recipient selected: 1 student' : 'Single recipient selected: 0 student';
        }
    }

    if (modeSelect) {
        modeSelect.addEventListener('change', refreshRecipientPreview);
    }
    if (studentSelect) {
        studentSelect.addEventListener('change', refreshRecipientPreview);
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            if (!modeSelect) {
                return;
            }
            if (modeSelect.value === 'all') {
                var total = parseInt((preview && preview.getAttribute('data-total-valid')) || '0', 10);
                var confirmMessage = 'Send this message to all supervised students?\n\nRecipients: ' + total + ' student(s).';
                if (!window.confirm(confirmMessage)) {
                    e.preventDefault();
                }
            }
        });
    }

    refreshRecipientPreview();
})();
</script>
</html>
