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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Evaluations</title>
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
                        <h3 class="panel-title"><strong>Field Evaluations</strong></h3>
                    </div>
                    <div class="panel-body">
                        <div class="alert alert-info" style="margin-bottom: 15px;">
                            This page shows field evaluation scores submitted by field supervisors.
                        </div>
                        <table id="evaluationsTable" class="table datatable">
                            <thead>
                                <tr>
                                    <th>Registration Number</th>
                                    <th>Student Name</th>
                                    <th>Field Supervisor</th>
                                    <th>Raw Score</th>
                                    <th>Normalized Score</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            function markColumnExists($conn, $columnName)
                            {
                                $checkSql = "SHOW COLUMNS FROM `mark` LIKE '".mysqli_real_escape_string($conn, $columnName)."'";
                                $checkResult = mysqli_query($conn, $checkSql);
                                return $checkResult && mysqli_num_rows($checkResult) > 0;
                            }

                            $answerExpr = array();
                            for ($i = 1; $i <= 14; $i++) {
                                $column = 'answer'.$i;
                                $answerExpr[] = markColumnExists($conn, $column) ? "COALESCE(m.`".$column."`,0) AS `".$column."`" : "0 AS `".$column."`";
                            }

                            $sql = "SELECT s.student_id, s.fname, s.lname, s.f_supervisor_id,
                                           fs.fname AS fs_fname, fs.lname AS fs_lname,
                                           ".implode(', ', $answerExpr)."
                                    FROM student s
                                    LEFT JOIN mark m ON m.student_id = s.student_id
                                    LEFT JOIN fieldsupervisor fs ON fs.f_supervisor_id = s.f_supervisor_id
                                    ORDER BY s.student_id";
                            $result = mysqli_query($conn, $sql);

                            if ($result) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $raw =
                                        (int)$row['answer1'] + (int)$row['answer2'] + (int)$row['answer3'] + (int)$row['answer4'] +
                                        (int)$row['answer5'] + (int)$row['answer6'] + (int)$row['answer7'] + (int)$row['answer8'] +
                                        (int)$row['answer9'] + (int)$row['answer10'] + (int)$row['answer11'] + (int)$row['answer12'] +
                                        (int)$row['answer13'] + (int)$row['answer14'];

                                    $normalized = round(($raw / 70) * 50, 0);
                                    $status = $raw > 0 ? 'Submitted' : 'Pending';
                                    $studentName = trim(($row['fname'] ?? '').' '.($row['lname'] ?? ''));
                                    $supervisorName = trim(($row['fs_fname'] ?? '').' '.($row['fs_lname'] ?? ''));
                                    if ($supervisorName === '') {
                                        $supervisorName = 'Not assigned';
                                    }

                                    echo '<tr>';
                                    echo '<td>'.htmlspecialchars($row['student_id']).'</td>';
                                    echo '<td>'.htmlspecialchars($studentName).'</td>';
                                    echo '<td>'.htmlspecialchars($supervisorName).'</td>';
                                    echo '<td>'.$raw.' / 70</td>';
                                    echo '<td>'.$normalized.' / 50</td>';
                                    echo '<td>'.htmlspecialchars($status).'</td>';
                                    echo '</tr>';
                                }
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>
<script type="text/javascript" src="html/js/plugins/datatables/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="html/js/plugins.js"></script>
<script type="text/javascript" src="html/js/actions.js"></script>
</body>
</html>
