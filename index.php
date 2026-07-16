<!DOCTYPE html>
<?php require_once(__DIR__ . '/constants/google-auth.php'); ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Uganda Martyrs University - Internship Management System</title>
    <link rel="stylesheet" href="css/modern-design.css?v=20260515a">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
</head>
<body>
    <?php $googleClientId = umuGoogleClientId(); ?>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <img src="assets/images/logo.png" alt="Uganda Martyrs University Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <h1 class="auth-title">Uganda Martyrs University</h1>
                <p class="auth-subtitle">Internship Management System</p>
            </div>

            <?php if (!empty($_GET['error'])): ?>
                <div style="background:#fde8e8;color:#b91c1c;border:1px solid #fca5a5;border-radius:6px;padding:10px 14px;margin-bottom:14px;font-size:.93rem;">
                    Invalid username or password. Please try again.
                </div>
            <?php endif; ?>

            <?php if (!empty($_GET['google_error'])): ?>
                <div style="background:#fff4e6;color:#9a4d00;border:1px solid #ffd8a8;border-radius:6px;padding:10px 14px;margin-bottom:14px;font-size:.93rem;">
                    <?= htmlspecialchars((string)$_GET['google_error']) ?>
                </div>
            <?php endif; ?>

            <form action="loggedin.php" method="post" novalidate>
                <div class="form-group">
                    <label class="form-label" for="user_username">Username</label>
                    <input 
                        id="user_username" 
                        type="text" 
                        class="form-input" 
                        name="user_username" 
                        autocomplete="username"
                        placeholder="Enter your username"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="user_password">Password</label>
                    <input 
                        id="user_password" 
                        type="password" 
                        class="form-input" 
                        name="user_password" 
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        required>
                </div>

                <div class="form-row">
                    <label class="form-checkbox">
                        <input type="checkbox" name="remember_me" value="1">
                        <span>Remember me</span>
                    </label>
                    <a class="form-link" href="passwordrequest.php">Forgot password?</a>
                </div>

                <button class="btn-login" type="submit">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div style="display:flex;align-items:center;gap:10px;margin:18px 0 14px;">
                <span style="height:1px;background:#e1e5eb;flex:1"></span>
                <span style="font-size:12px;color:#6b7e99;font-weight:600;">OR</span>
                <span style="height:1px;background:#e1e5eb;flex:1"></span>
            </div>

            <?php if ($googleClientId !== ''): ?>
                <form id="google-login-form" action="google-login.php" method="post" style="margin-bottom:8px;">
                    <input type="hidden" name="credential" id="google_credential" value="">
                </form>
                <div id="g_id_onload"
                    data-client_id="<?= htmlspecialchars($googleClientId) ?>"
                    data-context="signin"
                    data-ux_mode="popup"
                    data-callback="handleGoogleCredential"
                    data-auto_select="false"
                    data-itp_support="true">
                </div>
                <div class="g_id_signin"
                    data-type="standard"
                    data-shape="pill"
                    data-theme="outline"
                    data-text="signin_with"
                    data-size="large"
                    data-logo_alignment="left"
                    data-width="340">
                </div>
                <p style="margin-top:10px;font-size:12px;color:#6b7e99;">
                    Google sign-in supports only <strong>@umu.ac.ug</strong> and <strong>@stud.umu.ac.ug</strong> accounts.
                </p>
            <?php else: ?>
                <button class="btn-login" type="button" disabled style="background:#d6dbe3;color:#5f6c80;cursor:not-allowed;box-shadow:none;transform:none;">
                    <i class="fab fa-google"></i> Google Sign-In (Not Configured)
                </button>
            <?php endif; ?>

            <div class="auth-footer">
                <p>&copy; <?php echo date("Y"); ?> Uganda Martyrs University. All rights reserved.<br>
                <span style="opacity: 0.7;">Virtue et Sapientia</span></p>
            </div>
        </div>
    </div>

    <?php if ($googleClientId !== ''): ?>
        <script src="https://accounts.google.com/gsi/client" async defer></script>
        <script>
            function handleGoogleCredential(response) {
                if (!response || !response.credential) {
                    window.location.href = 'index.php?google_error=' + encodeURIComponent('Google sign-in did not return a credential.');
                    return;
                }
                var input = document.getElementById('google_credential');
                var form = document.getElementById('google-login-form');
                input.value = response.credential;
                form.submit();
            }
        </script>
    <?php endif; ?>
</body>
</html>
