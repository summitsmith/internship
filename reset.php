<?php
include('dbconfig.php');
require_once('constants/google-auth.php');

$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$username = '';
$category = '';
$googleEnabled = 0;
$canEnableGoogle = false;
$pendingTempIds = array();
$pageError = '';

if ($id === '') {
    $pageError = 'Missing user reference. Please start from the password reset request page.';
} else {
    $safeId = mysqli_real_escape_string($conn, $id);

    $userQuery = "SELECT username, designation, google_enabled FROM user WHERE user_id = '" . $safeId . "' LIMIT 1";
    $userResult = mysqli_query($conn, $userQuery);

    if ($userResult && mysqli_num_rows($userResult) === 1) {
        $userRow = mysqli_fetch_assoc($userResult);
        $username = $userRow['username'];
        $category = $userRow['designation'];
        $googleEnabled = isset($userRow['google_enabled']) ? (int)$userRow['google_enabled'] : 0;
        $canEnableGoogle = umuIsAllowedGoogleEmail($username);
    } else {
        $pageError = 'Account not found. Please request password reset again.';
    }

    $tempIdQuery = "SELECT recovery_password FROM password_recovery WHERE status = 'Pending' AND user_id = '" . $safeId . "'";
    $tempIdResult = mysqli_query($conn, $tempIdQuery);

    if ($tempIdResult) {
        while ($row = mysqli_fetch_assoc($tempIdResult)) {
            $pendingTempIds[] = $row['recovery_password'];
        }
    }

    if ($pageError === '' && count($pendingTempIds) === 0) {
        $pageError = 'No active temporary ID found. Please request a new reset email.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <link rel="stylesheet" href="login.css?v=20260515b">
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
</head>
<body>
    <main class="auth-page">
        <section class="brand-block">
            <div class="logo-frame">
                <img src="assets/images/logo.png" class="logo" alt="Uganda Martyrs University Logo">
            </div>
            <h1 class="uni-title">Uganda Martyrs University</h1>
            <p class="system-title">Internship Management System</p>
            <p class="motto">&quot;Virtue et Sapientia&quot;</p>
        </section>

        <section class="login-card" aria-label="Password reset form">
            <h2 class="card-title">Set New Password</h2>

            <?php if ($pageError !== ''): ?>
                <p class="status-message status-error"><?php echo htmlspecialchars($pageError); ?></p>
                <div class="helper-links">
                    <a href="passwordrequest.php">Request Password Reset Again</a>
                    <a href="index.php">Back to Sign In</a>
                </div>
            <?php else: ?>
                <p class="subtitle-text">Use the temporary ID sent to your email to complete password reset.</p>

                <form id="reset-form" action="resetprocess.php" method="get" class="login-form" novalidate>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                    <input type="hidden" name="desg" value="<?php echo htmlspecialchars($category); ?>">
                    <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">

                    <div class="input-group">
                        <label class="label" for="account_username">Username</label>
                        <input id="account_username" type="text" class="input" value="<?php echo htmlspecialchars($username); ?>" disabled>
                    </div>

                    <div class="input-group">
                        <label class="label" for="tempid">Temporary ID</label>
                        <input id="tempid" name="tempid" type="text" class="input" required>
                    </div>

                    <div class="input-group">
                        <label class="label" for="user_password">New Password</label>
                        <input id="user_password" name="newpass" type="password" class="input" minlength="4" required>
                    </div>

                    <div class="input-group">
                        <label class="label" for="user_cnf_password">Confirm New Password</label>
                        <input id="user_cnf_password" type="password" class="input" minlength="4" required>
                    </div>

                    <div class="input-group" style="margin-top:-2px;">
                        <?php if ($canEnableGoogle): ?>
                            <label class="form-checkbox" style="gap:8px;align-items:flex-start;">
                                <input type="checkbox" name="enable_google" value="1" <?php echo $googleEnabled === 1 ? 'checked' : ''; ?>>
                                <span style="line-height:1.35;">
                                    Enable Google login for this account
                                    <small style="display:block;color:#6b7e99;">You can still continue to login using username and password.</small>
                                </span>
                            </label>
                        <?php else: ?>
                            <p style="margin:0;color:#6b7e99;font-size:12px;">
                                Google login can be enabled only when your username is a valid <strong>@umu.ac.ug</strong> or <strong>@stud.umu.ac.ug</strong> email.
                            </p>
                        <?php endif; ?>
                    </div>

                    <p id="form-error" class="status-message status-error hidden"></p>

                    <button class="login-button login-button-small" type="submit">Update Password</button>
                </form>

                <div class="helper-links">
                    <a href="index.php">Back to Sign In</a>
                </div>
            <?php endif; ?>
        </section>

        <footer class="page-footer">
            <p>&copy; 2026 Uganda Martyrs University. All rights reserved.</p>
        </footer>
    </main>

    <?php if ($pageError === ''): ?>
        <script>
            (function () {
                var pendingTempIds = <?php echo json_encode($pendingTempIds); ?>;
                var form = document.getElementById('reset-form');
                var errorBox = document.getElementById('form-error');

                form.addEventListener('submit', function (event) {
                    var tempId = document.getElementById('tempid').value.trim();
                    var newPassword = document.getElementById('user_password').value;
                    var confirmPassword = document.getElementById('user_cnf_password').value;
                    var tempIdValid = pendingTempIds.indexOf(tempId) !== -1;

                    errorBox.classList.add('hidden');
                    errorBox.textContent = '';

                    if (!tempId || !newPassword || !confirmPassword) {
                        event.preventDefault();
                        errorBox.textContent = 'Please complete all fields.';
                        errorBox.classList.remove('hidden');
                        return;
                    }

                    if (newPassword !== confirmPassword) {
                        event.preventDefault();
                        errorBox.textContent = 'New password and confirmation do not match.';
                        errorBox.classList.remove('hidden');
                        return;
                    }

                    if (!tempIdValid) {
                        event.preventDefault();
                        errorBox.textContent = 'Invalid temporary ID. Please use the latest one sent to your email.';
                        errorBox.classList.remove('hidden');
                    }
                });
            })();
        </script>
    <?php endif; ?>
</body>
</html>
