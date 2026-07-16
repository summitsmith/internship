<?php
include('dbconfig.php');

$statusMessage = '';
$statusType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registrationNumber = isset($_POST['registration_number']) ? trim($_POST['registration_number']) : '';

    if ($registrationNumber === '') {
        $statusMessage = 'Please enter your registration number.';
        $statusType = 'error';
    } else {
        $safeRegistrationNumber = mysqli_real_escape_string($conn, $registrationNumber);
        $query = "SELECT user_id FROM user WHERE user_id = '" . $safeRegistrationNumber . "' AND designation = 'student' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) === 1) {
            header('Location: processemailstudentpasswordreset.php?id=' . urlencode($registrationNumber));
            exit;
        }

        $statusMessage = 'No student account was found for that registration number.';
        $statusType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Request</title>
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

        <section class="login-card" aria-label="Password reset request form">
            <h2 class="card-title">Password Reset</h2>
            <p class="subtitle-text">Enter your student registration number to receive reset instructions by email.</p>

            <?php if ($statusMessage !== ''): ?>
                <p class="status-message <?php echo $statusType === 'error' ? 'status-error' : 'status-success'; ?>">
                    <?php echo htmlspecialchars($statusMessage); ?>
                </p>
            <?php endif; ?>

            <form action="passwordrequest.php" method="post" class="login-form">
                <div class="input-group">
                    <label class="label" for="registration_number">Registration Number</label>
                    <input
                        id="registration_number"
                        name="registration_number"
                        type="text"
                        class="input"
                        placeholder="e.g. 2018-B200-10008"
                        value="<?php echo isset($registrationNumber) ? htmlspecialchars($registrationNumber) : ''; ?>"
                        required
                    >
                </div>

                <button class="login-button login-button-small" type="submit">Send Reset Link</button>
            </form>

            <div class="helper-links">
                <a href="index.php">Back to Sign In</a>
            </div>
        </section>

        <footer class="page-footer">
            <p>&copy; 2026 Uganda Martyrs University. All rights reserved.</p>
        </footer>
    </main>
</body>
</html>
