<?php
include "inactivity.php";
if (!isset($_SESSION['id'])) {
    header("Location:index.php");
    exit;
}
$id = isset($_GET['id']) ? trim($_GET['id']) : trim($_SESSION['id']);
$_SESSION["id"] = $id;
if ($id === '') {
    header("Location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <title>University Supervisors</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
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
                        <h3 class="panel-title"><strong>University Supervisors</strong></h3>
                        <div class="pull-right">
                            <button class="btn btn-info" data-toggle="modal" data-target="#addSupervisorModal">
                                <i class="fa fa-plus"></i> Add Supervisor
                            </button>
                            <button class="btn btn-danger toggle" data-toggle="exportTable">
                                <i class="fa fa-bars"></i> Export Data
                            </button>
                        </div>
                    </div>

                    <div class="panel-body pull-right" id="exportTable" style="display:none;">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="list-group border-bottom">
                                    <a href="#" class="list-group-item" onClick ="$('#customers').tableExport({type:'csv',escape:'false'});"><img src='img/icons/csv.png' width="24"/> CSV</a>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="list-group border-bottom">
                                    <a href="#" class="list-group-item" onClick ="$('#customers').tableExport({type:'excel',escape:'false'});"><img src='img/icons/xls.png' width="24"/> XLS</a>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="list-group border-bottom">
                                    <a href="#" class="list-group-item" onClick ="$('#customers').tableExport({type:'doc',escape:'false'});"><img src='img/icons/word.png' width="24"/> Word</a>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="list-group border-bottom">
                                    <a href="#" class="list-group-item" onClick ="$('#customers').tableExport({type:'pdf',escape:'false'});"><img src='img/icons/pdf.png' width="24"/> PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body">
                        <div class="alert alert-info">
                            Login username for University Supervisors is their email address.
                        </div>
                        <table id="customers" class="table datatable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Username</th>
                                    <th style="text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            include('dbconfig.php');
                            $sql = "SELECT us.univ_supervisor_id, us.fname, us.lname, us.email, us.tel, u.username
                                    FROM universitysupervisor us
                                    LEFT JOIN user u ON u.user_id = us.univ_supervisor_id
                                    ORDER BY us.univ_supervisor_id ASC";
                            $result = mysqli_query($conn, $sql);

                            while ($row = mysqli_fetch_assoc($result)) {
                                $superid = $row['univ_supervisor_id'] ?? '';
                                $fname = $row['fname'] ?? '';
                                $lname = $row['lname'] ?? '';
                                $name = trim($fname." ".$lname);
                                $email = $row['email'] ?? '';
                                $phone = $row['tel'] ?? '';
                                $username = $row['username'] ?? '';

                                echo "<tr>";
                                echo "<td>".htmlspecialchars((string) $superid)."</td>";
                                echo "<td>".htmlspecialchars((string) $name)."</td>";
                                echo "<td>".htmlspecialchars((string) $email)."</td>";
                                echo "<td>".htmlspecialchars((string) $phone)."</td>";
                                echo "<td>".htmlspecialchars((string) $username)."</td>";
                                echo "<td style=\"text-align:center;\">";
                                echo "<button type=\"button\" class=\"btn btn-xs btn-warning btn-edit\" ";
                                echo "data-id=\"".htmlspecialchars((string) $superid)."\" ";
                                echo "data-fname=\"".htmlspecialchars((string) $fname)."\" ";
                                echo "data-lname=\"".htmlspecialchars((string) $lname)."\" ";
                                echo "data-email=\"".htmlspecialchars((string) $email)."\" ";
                                echo "data-tel=\"".htmlspecialchars((string) $phone)."\" ";
                                echo "><span class=\"fa fa-pencil\"></span> Edit</button> ";
                                echo "<form method=\"POST\" action=\"admin_university_supervisor_action.php?id=".urlencode($id)."\" style=\"display:inline;\" onsubmit=\"return confirm('Delete this supervisor? Assigned students will be unassigned.');\">";
                                echo "<input type=\"hidden\" name=\"action\" value=\"delete\">";
                                echo "<input type=\"hidden\" name=\"supervisor_id\" value=\"".htmlspecialchars((string) $superid)."\">";
                                echo "<button type=\"submit\" class=\"btn btn-xs btn-danger\"><span class=\"fa fa-trash\"></span> Delete</button>";
                                echo "</form>";
                                echo "</td>";
                                echo "</tr>";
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

<div class="modal fade" id="addSupervisorModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="admin_university_supervisor_action.php?id=<?php echo urlencode($id); ?>">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Add University Supervisor</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="firstname" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phonenumber" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email (used as username)</label>
                        <input type="email" name="emailaddress" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Password (leave blank to auto-generate)</label>
                        <input type="text" name="password" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info">Save Supervisor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editSupervisorModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="admin_university_supervisor_action.php?id=<?php echo urlencode($id); ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="supervisor_id" id="edit_supervisor_id" value="">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Edit University Supervisor</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="firstname" id="edit_firstname" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" id="edit_lastname" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phonenumber" id="edit_phonenumber" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email (login username)</label>
                        <input type="email" name="emailaddress" id="edit_emailaddress" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>New Password (optional)</label>
                        <input type="text" name="password" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Update Supervisor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>

<script type='text/javascript' src='html/js/plugins/icheck/icheck.min.js'></script>
<script type="text/javascript" src="html/js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>

<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="html/js/plugins/datatables/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/tableExport.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jquery.base64.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/html2canvas.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/jspdf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/base64.js"></script>
<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-file-input.js"></script>
<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-select.js"></script>
<script type="text/javascript" src="html/js/plugins/tagsinput/jquery.tagsinput.min.js"></script>

<script type="text/javascript" src="html/js/plugins.js"></script>
<script type="text/javascript" src="html/js/actions.js"></script>
<script type="text/javascript">
$(document).ready(function () {
    $('.btn-edit').on('click', function () {
        $('#edit_supervisor_id').val($(this).data('id'));
        $('#edit_firstname').val($(this).data('fname'));
        $('#edit_lastname').val($(this).data('lname'));
        $('#edit_emailaddress').val($(this).data('email'));
        $('#edit_phonenumber').val($(this).data('tel'));
        $('#editSupervisorModal').modal('show');
    });
});
</script>
</body>
</html>
