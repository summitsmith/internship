<?php
include "inactivity.php";
if(!isset($_SESSION['id'])){
    header("Location:index.php");
    exit;
}
$id = isset($_GET['id']) ? trim($_GET['id']) : trim($_SESSION['id']);
$_SESSION["id"] = $id;
if($id === ''){
    header("Location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>        
        <!-- META SECTION -->
        <title>IMS-MAIN DASHBAORD</title>            
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
       <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
        <!-- END META SECTION -->
        
        <!-- CSS INCLUDE -->        
        <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
	  <!-- <script type="text/javascript" src="ajax.js"></script> -->
        <!-- EOF CSS INCLUDE -->                                     
    </head>
    <body>
        <!-- START PAGE CONTAINER -->
        <div class="page-container">
            
            <!-- START PAGE SIDEBAR -->
            <div class="page-sidebar">
                <!-- START X-NAVIGATION -->
                <ul class="x-navigation">
                     <!--Navigations-->
					<?php include'constants/admin.php'; ?>
                <!-- END X-NAVIGATION -->
            </div>
            <!-- END PAGE SIDEBAR -->
            
            <!-- PAGE CONTENT -->
            <div class="page-content">
                
                <!-- START X-NAVIGATION VERTICAL -->
                                 <?php include 'constants/topbar.php' ?>
              
                <!-- END X-NAVIGATION VERTICAL -->                     
                
                <!-- START BREADCRUMB -->
                <ul class="breadcrumb">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Manage</a></li>
                    <li class="active">Admin Dashboard</li>
                </ul>
                <!-- END BREADCRUMB -->                
                
                <!-- PAGE TITLE -->
                <div class="page-title">                    
                    <h2><span class="fa fa-bar-chart-o"></span> Internship System Administrator Dashboard</h2>
                </div>
                <!-- END PAGE TITLE -->                
                
                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">
                    <?php
                        include "dbconfig.php";

                        function fetchTotal($conn, $sql){
                            $res = $conn->query($sql);
                            if($res && $row = $res->fetch_assoc()){
                                return (int)$row["total"];
                            }
                            return 0;
                        }

                        $studentTotal = fetchTotal($conn, "SELECT COUNT(*) AS total FROM student");
                        $allocatedTotal = fetchTotal($conn, "SELECT COUNT(*) AS total FROM student WHERE placement_id IS NOT NULL AND placement_id != ''");
                        $unallocatedTotal = max(0, $studentTotal - $allocatedTotal);
                        $fieldSupervisorTotal = fetchTotal($conn, "SELECT COUNT(*) AS total FROM fieldsupervisor");
                        $universitySupervisorTotal = fetchTotal($conn, "SELECT COUNT(*) AS total FROM universitysupervisor");
                        $allocationRate = $studentTotal > 0 ? round(($allocatedTotal / $studentTotal) * 100) : 0;
                    ?>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info push-down-20">
                                <h4 style="margin: 0;">Internship Management Overview</h4>
                                <p style="margin: 8px 0 0 0;">Use this dashboard to monitor students, supervisor records, and allocation progress.</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <a href="adminstudents.php?id=<?php echo urlencode($id); ?>" class="tile tile-info tile-valign">
                                <?php echo number_format($studentTotal); ?>
                                <div class="informer informer-default dir-br"><span class="fa fa-users"></span> Total Students</div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="assignsupervisors.php?id=<?php echo urlencode($id); ?>" class="tile tile-success tile-valign">
                                <?php echo number_format($allocatedTotal); ?>
                                <div class="informer informer-default dir-br"><span class="fa fa-check"></span> Allocated Students</div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="assignsupervisors.php?id=<?php echo urlencode($id); ?>" class="tile tile-warning tile-valign">
                                <?php echo number_format($unallocatedTotal); ?>
                                <div class="informer informer-default dir-br"><span class="fa fa-exclamation-circle"></span> Pending Allocation</div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="resultsadminview.php?id=<?php echo urlencode($id); ?>" class="tile tile-primary tile-valign">
                                <?php echo number_format($allocationRate); ?>%
                                <div class="informer informer-default dir-br"><span class="fa fa-bar-chart"></span> Allocation Completion</div>
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Quick Actions</h3>
                                </div>
                                <div class="list-group">
                                    <a href="adminregistration.php?id=<?php echo urlencode($id); ?>" class="list-group-item"><span class="fa fa-edit"></span> Create Account</a>
                                    <a href="adminstudents.php?id=<?php echo urlencode($id); ?>" class="list-group-item"><span class="fa fa-user"></span> View Students</a>
                                    <a href="assignsupervisors.php?id=<?php echo urlencode($id); ?>" class="list-group-item"><span class="fa fa-random"></span> Student Allocation</a>
                                    <a href="resultsadminview.php?id=<?php echo urlencode($id); ?>" class="list-group-item"><span class="fa fa-graduation-cap"></span> Internship Marks</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Supervisor Records</h3>
                                </div>
                                <div class="panel-body">
                                    <p><strong>Field Supervisors:</strong> <?php echo number_format($fieldSupervisorTotal); ?></p>
                                    <p><strong>University Supervisors:</strong> <?php echo number_format($universitySupervisorTotal); ?></p>
                                    <hr />
                                    <a href="adminfieldsupervisors.php?id=<?php echo urlencode($id); ?>" class="btn btn-default btn-block"><span class="fa fa-user"></span> Manage Field Supervisors</a>
                                    <a href="adminsupervisors.php?id=<?php echo urlencode($id); ?>" class="btn btn-default btn-block"><span class="fa fa-user"></span> Manage University Supervisors</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Allocation Status</h3>
                                </div>
                                <div class="panel-body">
                                    <p>Allocated: <strong><?php echo number_format($allocatedTotal); ?></strong></p>
                                    <p>Pending: <strong><?php echo number_format($unallocatedTotal); ?></strong></p>
                                    <div class="progress progress-small">
                                        <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="<?php echo $allocationRate; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $allocationRate; ?>%;">
                                            <?php echo $allocationRate; ?>%
                                        </div>
                                    </div>
                                    <p class="text-muted" style="margin-top: 10px;">Dashboard content updated to match the internship management workflow.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END PAGE CONTENT WRAPPER -->
            </div>            
            <!-- END PAGE CONTENT -->
        </div>
        <!-- END PAGE CONTAINER -->
        
        <!-- MESSAGE BOX-->
        <div class="message-box animated fadeIn" data-sound="alert" id="mb-signout">
            <div class="mb-container">
                <div class="mb-middle">
                    <div class="mb-title"><span class="fa fa-sign-out"></span> Log <strong>Out</strong> ?</div>
                    <div class="mb-content">
                        <p>Are you sure you want to log out?</p>                    
                        <p>Press No if youwant to continue work. Press Yes to logout current user.</p>
                    </div>
                    <div class="mb-footer">
                        <div class="pull-right">
                            <a href="pages-login.html" class="btn btn-success btn-lg">Yes</a>
                            <button class="btn btn-default btn-lg mb-control-close">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END MESSAGE BOX-->

        <!-- START PRELOADS -->
        <audio id="audio-alert" src="audio/alert.mp3" preload="auto"></audio>
        <audio id="audio-fail" src="audio/fail.mp3" preload="auto"></audio>
        <!-- END PRELOADS -->
                
    <!-- START SCRIPTS -->
        <!-- START PLUGINS -->
        <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>        
        <!-- END PLUGINS -->

        <!-- START THIS PAGE PLUGINS-->        
        <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>
        <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
        
        <script type="text/javascript" src="js/plugins/knob/jquery.knob.min.js"></script>
        <script type="text/javascript" src="js/plugins/owl/owl.carousel.min.js"></script>        
        <script type="text/javascript" src="js/plugins/tagsinput/jquery.tagsinput.min.js"></script>
        <!-- END THIS PAGE PLUGINS-->        

        <!-- START TEMPLATE -->
        <script type="text/javascript" src="js/settings.js"></script>
        
        <script type="text/javascript" src="js/plugins.js"></script>        
        <script type="text/javascript" src="js/actions.js"></script>        
        <!-- END TEMPLATE -->
    <!-- END SCRIPTS -->         
    </body>
</html>






