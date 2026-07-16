<?php
include 'inactivity.php';
include 'dbconfig.php';

if (!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

$id = isset($_GET['id']) ? trim($_GET['id']) : trim($_SESSION['id']);
$_SESSION['id'] = $id;
if ($id === '') {
    header('Location:index.php');
    exit;
}

$userIdSafe = mysqli_real_escape_string($conn, $id);
$sql = "SELECT user_id, username, designation FROM user WHERE user_id = '$userIdSafe' LIMIT 1";
$result = mysqli_query($conn, $sql);
$user = $result ? mysqli_fetch_assoc($result) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
    <link rel="stylesheet" type="text/css" href="css/dashboard-modern.css?v=20260515a"/>
</head>
<body>
<div class="page-container">
    <div class="page-sidebar">
        <?php include 'constants/admin.php'; ?>
    </div>

    <div class="page-content">
        <?php include 'constants/topbar.php'; ?>

        <ul class="breadcrumb"></ul>

        <div class="page-content-wrap">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title"><strong>Admin Profile</strong></h3>
                    </div>
                    <div class="panel-body">
                        <?php if (!$user) { ?>
                            <div class="alert alert-danger">Could not load profile details.</div>
                        <?php } else { ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>User ID</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['user_id']); ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Role</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['designation']); ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>
<script type="text/javascript" src="html/js/plugins.js"></script>
<script type="text/javascript" src="html/js/actions.js"></script>
</body>
</html>
