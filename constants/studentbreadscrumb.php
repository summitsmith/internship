<ul class="breadcrumb">
<?php
$id = isset($_GET['id']) ? trim($_GET['id']) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');
$_SESSION["id"] = $id;

include('dbconfig.php');

$name = '';
$placement = '';
$supervisorname = 'Not assigned';
$supervisormail = 'Not assigned';
$supervisorcontact = 'Not assigned';

if ($id !== '') {
    $safeId = mysqli_real_escape_string($conn, $id);

    $sql = "SELECT fname, lname, placement_id FROM student WHERE student_id = '".$safeId."' LIMIT 1";
    $results = mysqli_query($conn, $sql);

    if ($results && ($row = mysqli_fetch_assoc($results))) {
        $name = trim($row['lname'].' '.$row['fname']);
        $placement = (string)$row['placement_id'];
    }

    $sql1 = "SELECT us.fname, us.lname, us.email, us.tel
             FROM student s
             LEFT JOIN universitysupervisor us ON us.univ_supervisor_id = s.univ_supervisor_id
             WHERE s.student_id = '".$safeId."'
             LIMIT 1";
    $results1 = mysqli_query($conn, $sql1);

    if ($results1 && ($row1 = mysqli_fetch_assoc($results1)) && !empty($row1['fname'])) {
        $supervisorname = trim($row1['lname'].' '.$row1['fname']);
        $supervisormail = $row1['email'];
        $supervisorcontact = $row1['tel'];
    }
}

if ($placement === '') {
    echo "<li><a href=\"\"></a></li>";
    echo "<li><a href=\"intern-form.php?id=".urlencode($id)."\"> Placement Details</a></li>";
}
?>
	<span class="pull-left">
	<h5>
		Supervisor:
		<em><strong><label><?php echo htmlspecialchars($supervisorname); ?></label></strong></em>
		&nbsp;Email:
		<em><strong><label><?php echo htmlspecialchars($supervisormail); ?></label></strong></em>
		&nbsp;Contact:
		<em><strong><label><?php echo htmlspecialchars($supervisorcontact); ?></label></strong></em>
	</h5>
	</span>

	<span class="pull-right"> Logged in As:
		<label><?php echo htmlspecialchars($name !== '' ? $name : '-')."</label><span class=\"muted\"> (".htmlspecialchars($id).")</span>";?> |
		<a href="" class="mb-control" data-box="#mb-signout">Log Out</a>
	</span>
</ul>

<!-- MESSAGE BOX-->
<div class="message-box animated fadeIn" data-sound="fail" id="mb-signout">
    <div class="mb-container">
        <div class="mb-middle">
            <div class="mb-title"><span class="fa fa-sign-out"></span> Log <strong>Out</strong> ?</div>
            <div class="mb-content">
                <p>Are you sure you want to log out?</p>
                <p>Press No if youwant to continue work. Press Yes to logout current user.</p>
            </div>
            <div class="mb-footer">
                <div class="pull-right">
                    <a href="logout.php" class="btn btn-success btn-lg">Yes</a>
                    <button class="btn btn-default btn-lg mb-control-close">No</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END MESSAGE BOX-->
