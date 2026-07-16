<?php 	
    include "inactivity.php";
    $id = isset($_GET['id']) ? trim($_GET['id']) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');
    if ($id === '') {
        header("Location:index.php");
        exit;
    }
    $_SESSION["id"] = $id;
?>


<html>

<head>
    <script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
    <script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
    <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>

	<?php include "constants/head.php"; ?>
	<link rel="stylesheet" href="css/student-layout-bridge.css?v=20260515a"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        .profile-tabs-nav.nav-tabs {
            border-bottom: 1px solid #dce1e8;
            margin-bottom: 14px;
            background: #f7f9fc;
            border-radius: 8px 8px 0 0;
            overflow: hidden;
            display: flex;
            width: 100%;
        }

        .profile-tabs-nav.nav-tabs > li {
            flex: 1 1 33.333%;
            float: none;
            min-width: 0;
        }

        .profile-tabs-nav.nav-tabs > li > a {
            font-weight: 700;
            color: #4a5f7a;
            padding: 12px 16px;
            margin-right: 0;
            border: 0;
            border-bottom: 3px solid transparent;
            background: transparent;
            text-align: center;
            white-space: normal;
            word-break: break-word;
        }

        .profile-tabs-nav.nav-tabs > li.active > a,
        .profile-tabs-nav.nav-tabs > li.active > a:focus,
        .profile-tabs-nav.nav-tabs > li.active > a:hover {
            color: #1a2332;
            border: 0;
            border-bottom: 3px solid #b40f2d;
            background: #ffffff;
        }

        .placement-warning {
            background: #fff4f4;
            border: 1px solid #f3c7cf;
            border-left: 4px solid #c41e3a;
            border-radius: 8px;
            color: #9b102d;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.45;
            padding: 12px 14px;
            margin-bottom: 14px;
        }

        .tab-content .messages .item {
            border: 1px solid #dde3ec;
            border-radius: 8px;
            margin-bottom: 10px;
            background: #ffffff;
        }

        .tab-content .messages .item .text {
            font-size: 20px;
            padding: 12px;
            color: #304861;
        }

        .tab-content .messages .item .heading a {
            font-size: 17px;
            font-weight: 700;
            color: #1e3550;
            word-break: break-word;
        }

        .personal-details-list .list-group-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            white-space: normal;
            word-break: break-word;
            padding: 12px 14px;
        }

        .personal-details-list .detail-label {
            color: #304861;
            font-weight: 500;
            flex: 1 1 45%;
        }

        .personal-details-list .detail-value {
            color: #1e3550;
            font-weight: 700;
            text-align: right;
            flex: 1 1 55%;
            word-break: break-word;
        }

        .placement-overview-grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-bottom: 10px;
        }

        .placement-overview-grid .item {
            border: 1px solid #dde3ec;
            border-radius: 8px;
            background: #ffffff;
            min-height: 130px;
        }

        .placement-overview-grid .item .text {
            font-size: 18px;
            padding: 12px;
            color: #304861;
        }

        .placement-overview-grid .item .heading a {
            font-size: 16px;
            font-weight: 700;
            color: #1e3550;
            word-break: break-word;
        }

        .placement-overview-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 12px;
        }

        #placement-edit-map {
            width: 100%;
            min-height: 540px;
            border: 1px solid #dce1e8;
            border-radius: 6px;
            margin-top: 8px;
            background: #f8fafc;
        }
        .map-help-text {
            font-size: 12px;
            color: #63748c;
            margin-top: 6px;
        }
        .map-step-title {
            margin-top: 14px;
            margin-bottom: 8px;
            padding: 10px 12px;
            border-left: 4px solid #2b7a3f;
            background: #eef8f0;
            color: #1b4f2a;
            font-weight: 700;
            border-radius: 4px;
        }
        @media (max-width: 991px) {
            #placement-edit-map {
                min-height: 420px;
            }

            .placement-overview-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (max-width: 576px) {
            #placement-edit-map {
                min-height: 340px;
            }

            .placement-warning {
                font-size: 14px;
            }

            .profile-tabs-nav.nav-tabs > li > a {
                padding: 10px 8px;
                font-size: 13px;
                line-height: 1.25;
            }

            .personal-details-list .list-group-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .personal-details-list .detail-value {
                text-align: left;
            }

            .placement-overview-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 420px) {
            .placement-overview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

	<script type="text/javascript">
        function myfunction(action){
            var actionn  = action;
            if(actionn == "edit"){
                document.getElementById("editcontent").style.display = "block";
                document.getElementById('editstudent').style.visibility = 'hidden';
            }
            if(actionn == "editplacement"){
                document.getElementById("editplacementcontent").style.display = "block";
                document.getElementById('editplacement').style.visibility = 'hidden';
                document.getElementById('canceleditplacement').style.display = 'block';
                if (window.placementEditMap && typeof window.placementEditMap.invalidateSize === 'function') {
                    setTimeout(function () {
                        window.placementEditMap.invalidateSize(true);
                    }, 120);
                }
               // document.getElementById('editplacement').hidden=true;
               // document.getElementById('canceleditplacement').setAttribute('hidden', 'false');
            }
            else if(actionn == "cancel"){
                document.getElementById("editcontent").style.display = "none";
                document.getElementById('editstudent').style.visibility = 'visible';
            }
            else if(actionn == "cancelplacement"){
                document.getElementById("editplacementcontent").style.display = "none";
                document.getElementById('editplacement').style.visibility = 'visible';
                document.getElementById('canceleditplacement').style.display = 'none';
            }
            else if(actionn == "cancelusername"){
                document.getElementById("usernamelabel").style.display = "none";
                document.getElementById('usernamefield').style.display = 'none';
                document.getElementById('saveChanges').disabled=true; 
                document.getElementById('newpassword').disabled=true; 
                document.getElementById('newpasswordconfirmed').disabled=true; 
            }
            else if(actionn == "editusername"){
                document.getElementById("usernamelabel").style.display = "block";
                document.getElementById('usernamefield').style.display = 'block';
            }
        } 

        function checkOldPassword(){
            //alert("two");
            var num = document.getElementById('oldpasswordhidden').value;
            $('#oldpassword').keyup(function(e) {
                $oldpass = $(this).val();
                if($oldpass == num){
                    enableNewPassword();
                }
                else {
                    disableNewPassword();
                    disableSave();            
                }
            });            
        }

        function enableNewPassword(){
            document.getElementById('newpassword').disabled=false;
            document.getElementById('newpasswordconfirmed').disabled=false;
        }
        function disableNewPassword(){
            document.getElementById('newpassword').disabled=true;
            document.getElementById('newpasswordconfirmed').disabled=true;
        }

        window.onload = function() {
            checkOldPassword();
         // checkNewPassword();
         // checkConfirmPassword();
        };

        function nospacefunction(){
            document.getElementById('usernamefield').onkeydown = function (event) {
              var event = event || window.event;  // get event object
              var key = event.keyCode || event.which; // get key cross-browser
              
              if (key == 32) { //Space bar key code
                //Prevent default action, which is inserting space
                if (event.preventDefault) event.preventDefault(); //normal browsers
                event.returnValue = false; //IE
              }
            };
        }

        
           
	</script>
</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebar-modern.php"; ?>

</div>

<div class="page-content">
        <?php include "constants/header-modern.php"; ?>
	<!-- START BREADCRUMB -->
		<?php include('constants/studentbreadscrumb.php');?>
	<!-- END BREADCRUMB -->   
		                
	<!-- PAGE CONTENT WRAPPER -->
	<div class="page-content-wrap"> 
		<div class="row">
			<div class="col-md-12">
				<div class="content-frame col-md-12">
		            <div class="panel-heading" style="">
		                <h5 class="pull-right panel-title" id="headname"> My Profile</h5>   	                
		            </div>
		            <div class="panel-body col-md-12" id="studentdisplay" style=\"width:100%;\">
	            	    <div class="tabs content-frame" style=\"width:100%;\">
                                <?php 
                                    include('dbconfig.php');

                                    $fname = "";
                                    $lname = "";
                                    $regno = "";
                                    $email = "";
                                    $phonenum = "";
                                    $course = "";
                                    $name = "";
                                    $placementid = "";
                                    $fieldsupervisorid = "";
                                    //===================
                                    $placementname = "";
                                    $placementtel = "";
                                    $placementemail = "";
                                    $placementaddress = "";
                                    $placementEndDate = "";
                                    $attachmentLetterPath = "";
                                    $attachmentLetterName = "";
                                    $placementLat = "";
                                    $placementLng = "";
                                    $mapAddressLabel = "";
                                    //===================
                                    $fieldfname = "";
                                    $fieldlname = "";
                                    $fieldtel = "";
                                    $fieldemail = "";
                                    //===================
                                    $username = "";
                                    $oldpassword = "";

                                    $sql = "SELECT `student_id`, `fname`, `lname`, `course`, `tel`, `email`,`placement_id`,`f_supervisor_id` FROM `student` WHERE `student_id` = '".$id."'";

                                    $result = mysqli_query($conn, $sql);

                                    while ($row = mysqli_fetch_array($result)) {
                                        $fname = $row['fname'];
                                        $lname = $row['lname'];
                                        $regno = $row['student_id'];
                                        $email = $row['email'];
                                        $phonenum = $row['tel'];
                                        $course = $row['course'];
                                        $placementid = $row['placement_id'];
                                        $fieldsupervisorid = $row['f_supervisor_id'];
                                        $name = $row['lname']." ".$row['fname'];
                                    }

                                    $hasPlacementEndDate = false;
                                    $hasAttachmentPath = false;
                                    $hasAttachmentName = false;
                                    $hasStudentAttachmentPath = false;
                                    $hasStudentAttachmentName = false;

                                    $checkColumnRes = mysqli_query($conn, "SHOW COLUMNS FROM `internplacement` LIKE 'placement_end_date'");
                                    $hasPlacementEndDate = $checkColumnRes && mysqli_num_rows($checkColumnRes) > 0;

                                    $checkColumnRes = mysqli_query($conn, "SHOW COLUMNS FROM `internplacement` LIKE 'attachment_letter_path'");
                                    $hasAttachmentPath = $checkColumnRes && mysqli_num_rows($checkColumnRes) > 0;

                                    $checkColumnRes = mysqli_query($conn, "SHOW COLUMNS FROM `internplacement` LIKE 'attachment_letter_name'");
                                    $hasAttachmentName = $checkColumnRes && mysqli_num_rows($checkColumnRes) > 0;

                                    $checkColumnRes = mysqli_query($conn, "SHOW COLUMNS FROM `student` LIKE 'placement_letter_path'");
                                    $hasStudentAttachmentPath = $checkColumnRes && mysqli_num_rows($checkColumnRes) > 0;

                                    $checkColumnRes = mysqli_query($conn, "SHOW COLUMNS FROM `student` LIKE 'placement_letter_name'");
                                    $hasStudentAttachmentName = $checkColumnRes && mysqli_num_rows($checkColumnRes) > 0;

                                    $placementEndExpr = $hasPlacementEndDate ? "`placement_end_date`" : "NULL AS `placement_end_date`";
                                    $attachmentPathExpr = $hasAttachmentPath ? "`attachment_letter_path`" : "NULL AS `attachment_letter_path`";
                                    $attachmentNameExpr = $hasAttachmentName ? "`attachment_letter_name`" : "NULL AS `attachment_letter_name`";

                                    $sql2 = "SELECT `placement_id`, `organisationname`, `tel`, `email`, `location`, ".$placementEndExpr.", ".$attachmentPathExpr.", ".$attachmentNameExpr." FROM `internplacement` WHERE `placement_id` = '".$placementid."'";

                                    $result2 = mysqli_query($conn,$sql2);

                                    while($row = mysqli_fetch_array($result2)){
                                        $placementname = $row['organisationname'];
                                        $placementtel = $row['tel'];
                                        $placementemail = $row['email'];
                                        $placementaddress = $row['location'];
                                        $placementEndDate = isset($row['placement_end_date']) ? (string)$row['placement_end_date'] : '';
                                        $attachmentLetterPath = isset($row['attachment_letter_path']) ? (string)$row['attachment_letter_path'] : '';
                                        $attachmentLetterName = isset($row['attachment_letter_name']) ? (string)$row['attachment_letter_name'] : '';
                                    }

                                    if ($hasStudentAttachmentPath || $hasStudentAttachmentName) {
                                        $studentLetterPathExpr = $hasStudentAttachmentPath ? "`placement_letter_path`" : "NULL AS `placement_letter_path`";
                                        $studentLetterNameExpr = $hasStudentAttachmentName ? "`placement_letter_name`" : "NULL AS `placement_letter_name`";
                                        $studentLetterSql = "SELECT ".$studentLetterPathExpr.", ".$studentLetterNameExpr." FROM `student` WHERE `student_id` = '".$id."' LIMIT 1";
                                        $studentLetterRes = mysqli_query($conn, $studentLetterSql);
                                        if ($studentLetterRes && ($studentLetterRow = mysqli_fetch_assoc($studentLetterRes))) {
                                            $studentLetterPath = isset($studentLetterRow['placement_letter_path']) ? trim((string)$studentLetterRow['placement_letter_path']) : '';
                                            $studentLetterName = isset($studentLetterRow['placement_letter_name']) ? trim((string)$studentLetterRow['placement_letter_name']) : '';
                                            if ($studentLetterPath !== '') {
                                                $attachmentLetterPath = $studentLetterPath;
                                                $attachmentLetterName = $studentLetterName;
                                            }
                                        }
                                    }

                                    if (!empty($placementid)) {
                                        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `placement_geolocation` (
                                            `id` INT(11) NOT NULL AUTO_INCREMENT,
                                            `placement_id` VARCHAR(30) NOT NULL,
                                            `latitude` DECIMAL(10,7) NOT NULL,
                                            `longitude` DECIMAL(10,7) NOT NULL,
                                            `picked_address` VARCHAR(500) DEFAULT NULL,
                                            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                                            PRIMARY KEY (`id`),
                                            UNIQUE KEY `uniq_placement_geolocation_placement` (`placement_id`)
                                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

                                        $safePlacementId = mysqli_real_escape_string($conn, (string)$placementid);
                                        $geoSql = "SELECT `latitude`, `longitude`, `picked_address` FROM `placement_geolocation` WHERE `placement_id` = '".$safePlacementId."' LIMIT 1";
                                        $geoRes = mysqli_query($conn, $geoSql);
                                        if ($geoRes && ($geoRow = mysqli_fetch_assoc($geoRes))) {
                                            $placementLat = (string)$geoRow['latitude'];
                                            $placementLng = (string)$geoRow['longitude'];
                                            $mapAddressLabel = isset($geoRow['picked_address']) ? (string)$geoRow['picked_address'] : '';
                                        }
                                    }

                                    $sql3 = "SELECT `f_supervisor_id`, `fname`, `lname`, `organisation`, `tel`, `email`, `status`, `placement_id` FROM `fieldsupervisor` WHERE `f_supervisor_id` = '".$fieldsupervisorid."'";

                                    $result3 = mysqli_query($conn,$sql3);

                                    while($row = mysqli_fetch_array($result3)){
                                        $fieldfname = $row['fname'];
                                        $fieldlname = $row['lname'];
                                        $fieldtel = $row['tel'];
                                        $fieldemail = $row['email'];
                                    }

                                    $sql4 = "SELECT `user_id`, `username`, `password`, `designation` FROM `user` WHERE `user_id` = '".$id."'";

                                    $result4 = mysqli_query($conn,$sql4);

                                    while($row = mysqli_fetch_array($result4)){
                                        $oldpassword = $row['password'];
                                        $username = $row['username'];
                                    }
                                ?>  
                                <ul class="nav nav-tabs nav-justified profile-tabs-nav">
                                    <li class="active"><a href="#week2" data-toggle="tab">Placement Details</a></li>
                                    <li><a href="#week1" data-toggle="tab">Personal Details</a></li>
                                    <li><a href="#week3" data-toggle="tab">Reset Password</a></li>
                                   
                                </ul>                    
                                <div class="panel-body tab-content" style=\"width:100%;\">
                                    <div class="tab-pane" id="week1">
                                        
                                        <div class="col-md-4">
                                            <div class="panel-info">
                                                <div class="panel-body list-group border-bottom personal-details-list">
                                                    <a href="#" class="list-group-item"><span class="detail-label">First Name</span><span class="detail-value"><?php echo $fname;?></span></a>
                                                    <a href="#" class="list-group-item"><span class="detail-label">Last Name</span><span class="detail-value"><?php echo $lname;?></span></a>
                                                    <a href="#" class="list-group-item"><span class="detail-label">Registration Number</span><span class="detail-value"><?php echo $regno;?></span></a>
                                                    <a href="#" class="list-group-item"><span class="detail-label">Course | Program</span><span class="detail-value"><?php echo $course;?></span></a>
                                                    <a href="#" class="list-group-item"><span class="detail-label">Telephone Number</span><span class="detail-value"><?php echo $phonenum;?></span></a>
                                                    <a href="#" class="list-group-item"><span class="detail-label">Email</span><span class="detail-value"><?php echo $email;?></span></a>
                                                    <div class="row" style="padding-top:10px;">                                               
                                                        <div class="pull-right">
                                                            <button id="editstudent" onclick="myfunction('edit')" class="btn btn-info btn-block"><span class="fa fa-edit"></span> Edit</button>
                                                        </div>
                                                    </div>
                                                </div>                                                                              
                                            </div>
                                        </div>
                                        <div class="col-md-8" id="editcontent" style="display:none;">
                                            <div class="block panel-default content-frame">
                                                <form class="form-horizontal" role="form" action="updatestudentdetails.php?id=<?php echo $id;?>"  method="POST">                                    
                                                    <div class="col-md-8">
                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">First Name</label>
                                                            <div class="col-md-10">
                                                                <input type="text" class="form-control" name="firstname" required="" placeholder="<?php echo $fname;?>"></input>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">Last Name</label>
                                                            <div class="col-md-10">
                                                                <input type="text" class="form-control" name="lastname" required="" placeholder="<?php echo $lname;?>"></input>
                                                            </div>
                                                        </div>
                                                        <!--
                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">Registration Number</label>
                                                            <div class="col-md-10">
                                                                <input type="text" class="form-control" name="studentregnumber" required="" placeholder="<?php echo $regno;?>"></input>
                                                            </div>
                                                        </div>
                                                        -->
                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">Course | Program</label>
                                                            <div class="col-md-10">
                                                                <input type="text" class="form-control" name="courseprogram" required="" placeholder="<?php echo $course;?>"></input>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">Phone Number</label>
                                                            <div class="col-md-10">
                                                                <input type="text" class="form-control" name="studentphonenumber" required="" placeholder="<?php echo $phonenum;?>"></input>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">Email Address</label>
                                                            <div class="col-md-10">
                                                                <input type="text" class="form-control" name="studentemail" required="" placeholder="<?php echo $email;?>"></input>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="col-md-4"> 
                                                                <button type="button" onclick="myfunction('cancel')" class="btn btn-danger btn-block pull-left">Cancel</button>
                                                            </div>
                                                            <div class="col-md-4"> 
                                                                <button type="reset" class="btn btn-default btn-block">Clear</button>
                                                            </div>                                 
                                                            <div class="col-md-4">                                 
                                                                <button type="submit" class="btn btn-info btn-block pull-right">Update Changes</button>
                                                            </div>
                                                            
                                                        </div>
                                                    </div>                              
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane active" id="week2">
                                        <div class="placement-warning">Only use this form for editing placement details. If this is your first time adding placement details, use the Placement Details button on the left menu.</div>
                                        <div class="col-md-12">
                                            <div class="placement-overview-grid">
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        Placement | Organisation Name
                                                        <div class="heading">
                                                            <a href="#"><?php echo $placementname;?></a>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        Placement | Organisation Telephone Number
                                                        <div class="heading">
                                                            <a href="#"><?php echo $placementtel;?></a>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        Placement | Organisation Email
                                                        <div class="heading">
                                                            <a href="#"><?php echo $placementemail;?></a>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        Placement | Organisation Address
                                                        <div class="heading">
                                                            <a href="#"><?php echo $placementaddress;?></a>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        Placement End Date
                                                        <div class="heading">
                                                            <a href="#"><?php echo htmlspecialchars($placementEndDate !== '' ? $placementEndDate : 'Not set'); ?></a>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        Attachment Letter
                                                        <div class="heading">
                                                            <?php if ($attachmentLetterPath !== '') { ?>
                                                                <a href="<?php echo htmlspecialchars($attachmentLetterPath); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($attachmentLetterName !== '' ? $attachmentLetterName : basename($attachmentLetterPath)); ?></a>
                                                            <?php } else { ?>
                                                                <a href="#">Not uploaded</a>
                                                            <?php } ?>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        Field Supervisor Name
                                                        <div class="heading">
                                                            <a href="#"><?php echo $fieldlname." ".$fieldfname;?></a>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        Field Supervisor Telephone Number
                                                        <div class="heading">
                                                            <a href="#"><?php echo $fieldtel;?></a>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        Field Supervisor Email
                                                        <div class="heading">
                                                            <a href="#"><?php echo $fieldemail;?></a>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="placement-overview-actions">
                                                <button id="editplacement" onclick="myfunction('editplacement')" class="btn btn-info"><span class="fa fa-edit"></span> Edit</button>
                                                <button id="canceleditplacement" onclick="myfunction('cancelplacement')" style="display:none" class="btn btn-default" hidden=""><span class="fa fa-times"></span> Cancel</button>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-8" id="editplacementcontent" style="display:none;">
                                            <div class="block panel-default content-frame">
                                                <form class="form-horizontal" id="placemntform" action="updateplacementdetails-v2.php?id=<?php echo $id;?>"  method="POST" enctype="multipart/form-data">                                                 
                                                    <div class="col-md-12">
                                                        <label class="col-md-12 control-label" style="text-align:left;">Placement | Organisation Name</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="text" class="form-control" required="" value ="<?php echo $placementname;?>" name="orgname" ></input>
                                                            </div>
                                                        </div>
                                                        <label class="col-md-12 control-label" style="text-align:left;">Placement | Organisation Telephone No.</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="text" class="form-control" name="orgtel" required="" value="<?php echo $placementtel;?>"></input>
                                                            </div>
                                                        </div>
                                                        <label class="col-md-12 control-label" style="text-align:left;">Placement | Organisation Email</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="text" class="form-control" name="orgemail" required="" value="<?php echo $placementemail;?>"></input>
                                                            </div>
                                                        </div>
                                                        <label class="col-md-12 control-label" style="text-align:left;">Placement | Organisation Address</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                               <textarea id="addresstext" type="text" name="orgaddress" class="form-control" rows="5" value="<?php echo $placementaddress;?>"></textarea>
                                                            </div>
                                                        </div>
                                                        <label class="col-md-12 control-label" style="text-align:left;">Placement End Date</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="date" class="form-control" name="placement_end_date" required="" value="<?php echo htmlspecialchars($placementEndDate); ?>"></input>
                                                            </div>
                                                        </div>
                                                        <label class="col-md-12 control-label" style="text-align:left;">Attachment Letter (Optional replacement)</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="file" class="form-control" name="placement_attachment_letter" accept=".pdf,.jpg,.jpeg,.png"></input>
                                                                <span class="help-block">Leave empty to keep current letter. Allowed: PDF, JPG, JPEG, PNG (max 10MB).</span>
                                                            </div>
                                                        </div>

                                                    </div>                                
                                                    <div class="col-md-12">
                                                        <label class="col-md-12 control-label" style="text-align:left;">Field Supervisor First Name</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="text" class="form-control" name="fieldsupervisorfname" required="" value ="<?php echo $fieldfname;?>"></input>
                                                            </div>
                                                        </div>
                                                        <label class="col-md-12 control-label" style="text-align:left;">Field Supervisor Surnname</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="text" class="form-control" name="fieldsupervisorlname" required="" value ="<?php echo $fieldlname;?>"></input>
                                                            </div>
                                                        </div>
                                                        <label class="col-md-12 control-label" style="text-align:left;">Field Supervisor Telephone Number</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="text" class="form-control" name="fieldtel" required="" value="<?php echo $fieldtel;?>"></input>
                                                            </div>
                                                        </div>
                                                        <label class="col-md-12 control-label" style="text-align:left;">Field Supervisor Email</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="email" class="form-control email" name="fieldemail" required="" value="<?php echo $fieldemail;?>"></input>
                                                            </div>
                                                        </div>

                                                        <label class="col-md-12 control-label" style="text-align:left;">Pick Location on Map</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <div class="map-step-title">Final Step: Pin Exact Location</div>
                                                                <div class="row">
                                                                    <div class="col-md-7">
                                                                        <input type="text" id="map-search-edit-location" class="form-control" value="<?php echo htmlspecialchars($mapAddressLabel !== '' ? $mapAddressLabel : $placementaddress); ?>" placeholder="Search placement address"/>
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <button type="button" class="btn btn-default" id="map-search-edit-btn"><i class="fa fa-search"></i> Find</button>
                                                                    </div>
                                                                </div>
                                                                <div id="placement-edit-map"></div>
                                                                <input type="hidden" name="map_latitude" id="map_latitude_edit" value="<?php echo htmlspecialchars($placementLat); ?>" required=""/>
                                                                <input type="hidden" name="map_longitude" id="map_longitude_edit" value="<?php echo htmlspecialchars($placementLng); ?>" required=""/>
                                                                <input type="hidden" name="map_location_label" id="map_location_label_edit" value="<?php echo htmlspecialchars($mapAddressLabel); ?>"/>
                                                                <div class="map-help-text" id="selected-edit-map-coords">Select map point for this placement.</div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">                                                            
                                                            <div class="col-md-6"> 
                                                                <button type="reset" class="btn btn-default btn-block pull-left">Clear</button>
                                                            </div>                                 
                                                            <div class="col-md-6">                               
                                                               <button type="submit" class="btn btn-info btn-block pull-right"><i class="glyphicon glyphicon-floppy-saved"></i> Update Changes</button>
                                                            </div>                                                            
                                                        </div>
                                                    </div>                             
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="week3">
                                        
                                        <div class="col-md-3">
                                            <div class="messages">
                                                <div class="item item-visible">
                                                    <div class="text">
                                                        User Name
                                                        <div class="heading">
                                                            <a href="#"><?php echo $username;?></a>
                                                            <strong class="pull-right glyphicon glyphicon-ok"></strong>
                                                        </div>                                                        
                                                    </div>
                                                    <div class="row" style="padding-top:10px;">                                               
                                                    <div class="pull-right">
                                                        <button id="" onclick="myfunction('editusername')" class="btn btn-info btn-block"><span class="fa fa-edit"></span> Edit User Name</button>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6" id="editprofilecontent" style="display:block;">
                                            <div class="block panel-default content-frame">
                                                <form class="form-horizontal" role="form" action="updatestudentlogindetails.php?id=<?php echo $id;?>"  method="POST">                                    
                                                    <div class="col-md-6">
                                                        <label class="col-md-12 control-label" id="usernamelabel" style="text-align:left; display:none;">User Name</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="text" id="usernamefield" onkeydown="nospacefunction()" onkeyup="javascript:this.value=this.value.toLowerCase();" name="username" class="form-control" value ="<?php echo $username;?>" placeholder ="<?php echo $username;?>" style="display:none;" required=""></input>
                                                            </div>
                                                        </div>
                                                    </div>                                
                                                    <div class="col-md-6">                                                     
                                                        <label class="col-md-12 control-label" style="text-align:left;">Old Password</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="password" class="form-control" type="password" id="oldpassword" onchange="checkOldPassword()" required=""></input>
                                                                <input type="text" type="password" value="<?php echo $oldpassword;?>" id="oldpasswordhidden" hidden=""></input>
                                                            </div>
                                                        </div>                                                       
                                                        <label class="col-md-12 control-label" style="text-align:left;">New Password</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="password" class="form-control" disabled="" type="password" onkeyup="checkNewPassword()" id="newpassword" required=""></input>
                                                            </div>
                                                        </div>
                                                        <label class="col-md-12 control-label" style="text-align:left;">Confirm New Password</label>
                                                        <div class="form-group">
                                                            <div class="col-md-12">
                                                                <input type="password" name="newpasswordconf" class="form-control" disabled="" type="password" onkeyup="checkConfirmPassword()" id="newpasswordconfirmed" required=""></input>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="col-md-6"> 
                                                                <button type="reset" onclick="myfunction('cancelusername')" class="btn btn-danger btn-block pull-left">Clear</button>
                                                            </div>                                 
                                                            <div class="col-md-6">                                 
                                                                <button type="submit" id="saveChanges" class="btn btn-info btn-block pull-right" disabled="">Save Changes</button>
                                                            </div>                                                            
                                                        </div>
                                                    </div>                             
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                        
                                </div>
                            
                        </div>                        
                        <!-- END VERTICAL TABS WITH HEADING -->
		            </div>                            
		        </div> 	
			</div>
		</div>
	</div>
	<!-- END PAGE CONTENT WRAPPER -->    
	
</div>

</div>
        <!-- START PRELOADS -->
        <audio id="audio-alert" src="" preload="auto"></audio>
        <audio id="audio-fail" src="" preload="auto"></audio>
        <!-- END PRELOADS -->                         
        
    <!-- START SCRIPTS -->
        
        <!-- THIS PAGE PLUGINS -->        
        <script type='text/javascript' src='html/js/plugins/icheck/icheck.min.js'></script>
        <script type="text/javascript" src="html/js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>  

       <!--  <script type="text/javascript" src="html/js/plugins/summernote/summernote.js"></script> 

        END PAGE PLUGINS -->
        
        <!-- START TEMPLATE -->
        
        <script type="text/javascript" src="html/js/plugins.js"></script>        
        <script type="text/javascript" src="html/js/actions.js"></script>  
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script type="text/javascript">
        /*
            $("#addresstext").summernote({
                height: 150,
                toolbar: false,
                placeholder: 'type with apple, orange, watermelon and lemon',
                hint: {
                    words: ['apple', 'orange', 'watermelon', 'lemon'],
                    match: /\b(\w{1,})$/,
                    search: function (keyword, callback) {
                    callback($.grep(this.words, function (item) {
                        return item.indexOf(keyword) === 0;
                    }));
                    }
                }
            });
            */
            
        </script>
        <script>
            (function() {
                var mapContainer = document.getElementById('placement-edit-map');
                if (!mapContainer) {
                    return;
                }

                var initialLat = parseFloat(document.getElementById('map_latitude_edit').value);
                var initialLng = parseFloat(document.getElementById('map_longitude_edit').value);
                var hasInitialPoint = !isNaN(initialLat) && !isNaN(initialLng);
                var initialCenter = hasInitialPoint ? [initialLat, initialLng] : [0.3476, 32.5825];
                var initialZoom = hasInitialPoint ? 14 : 10;

                var map = L.map('placement-edit-map').setView(initialCenter, initialZoom);
                window.placementEditMap = map;
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                function refreshEditMapSize() {
                    setTimeout(function () {
                        map.invalidateSize(true);
                    }, 120);
                }

                refreshEditMapSize();
                $(window).on('resize', refreshEditMapSize);
                $('a[href="#week2"]').on('shown.bs.tab click', function () {
                    refreshEditMapSize();
                    setTimeout(refreshEditMapSize, 260);
                });
                $('#editplacement').on('click', function () {
                    refreshEditMapSize();
                    setTimeout(refreshEditMapSize, 260);
                });

                var marker = null;

                function setPoint(lat, lng, label) {
                    var latNum = Number(lat);
                    var lngNum = Number(lng);
                    if (isNaN(latNum) || isNaN(lngNum)) {
                        return;
                    }

                    if (marker) {
                        marker.setLatLng([latNum, lngNum]);
                    } else {
                        marker = L.marker([latNum, lngNum], {draggable: true}).addTo(map);
                        marker.on('dragend', function(event) {
                            var p = event.target.getLatLng();
                            setPoint(p.lat, p.lng, document.getElementById('map_location_label_edit').value);
                        });
                    }

                    document.getElementById('map_latitude_edit').value = latNum.toFixed(7);
                    document.getElementById('map_longitude_edit').value = lngNum.toFixed(7);
                    if (label) {
                        document.getElementById('map_location_label_edit').value = label;
                    }
                    document.getElementById('selected-edit-map-coords').innerText = 'Selected: Lat ' + latNum.toFixed(7) + ', Lng ' + lngNum.toFixed(7);
                    map.panTo([latNum, lngNum]);
                }

                if (hasInitialPoint) {
                    setPoint(initialLat, initialLng, document.getElementById('map_location_label_edit').value);
                }

                map.on('click', function(e) {
                    setPoint(e.latlng.lat, e.latlng.lng, document.getElementById('map-search-edit-location').value);
                });

                function findOnMap(query) {
                    if (!query || query.trim() === '') {
                        return;
                    }
                    $.getJSON('https://nominatim.openstreetmap.org/search', {
                        format: 'json',
                        limit: 1,
                        q: query
                    }).done(function(data) {
                        if (Array.isArray(data) && data.length > 0) {
                            setPoint(data[0].lat, data[0].lon, query);
                            map.setView([Number(data[0].lat), Number(data[0].lon)], 14);
                        }
                    });
                }

                $('#map-search-edit-btn').on('click', function() {
                    findOnMap($('#map-search-edit-location').val());
                });

                $('#placemntform').on('submit', function(event) {
                    if ($.trim($('#map_latitude_edit').val()) === '' || $.trim($('#map_longitude_edit').val()) === '') {
                        event.preventDefault();
                        alert('Please pick the placement point on the map before saving changes.');
                    }
                });
            })();

            function checkNewPassword() {
                var y = document.getElementById("newpasswordconfirmed").value;
                var x = document.getElementById("newpassword").value;
                if(y == x){
                    document.getElementById('saveChanges').disabled=false; 
                }
                else{
                    document.getElementById('saveChanges').disabled=true;
                }
            }
            function checkConfirmPassword() {
                var y = document.getElementById("newpasswordconfirmed").value;
                var x = document.getElementById("newpassword").value;

                if(y == x){
                    document.getElementById('saveChanges').disabled=false;
                }
                else{
                    document.getElementById('saveChanges').disabled=true;
                }
            }
/*
            $(document).ready(function(){
                $("input").keydown(function(){
                    $("input").css("background-color", "yellow");
                });
                $("input").keyup(function(){
                    $("input").css("background-color", "pink");
                });
            });
            */
        </script>
</body>

</html>