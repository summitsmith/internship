<?php require_once 'constants/uni-session-init.php'; ?>
<html>

<head>

<?php include "constants/head.php"; ?>
<link rel="stylesheet" href="css/university-layout-bridge.css?v=20260517b"/>

</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebar-modern.php"; ?>

</div>

<div class="page-content">
<?php include "constants/header-modern.php"; ?>
        <?php include('constants/universitybreadscrumb.php');?>

                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">
                
                    <div class="row">
                        <div class="col-md-12">
                            
                            <!-- START DATATABLE EXPORT -->
                            <div class="panel panel-default">
                                <div class="panel-heading"> 
                                    <h3 class="panel-title">Students Details</h3>
                                    <div class="btn-group pull-right">
                                        <button class="btn btn-danger dropdown-toggle" data-toggle="dropdown"><i class="fa fa-bars"></i> Export Data</button>
                                        <ul class="dropdown-menu animated zoomIn">
                                            <li><a href="#" onClick ="$('#customers2').tableExport({type:'excel',escape:'false'});"><img src='img/icons/xls.png' width="24"/> XLS</a></li>
                                            <li><a href="#" onClick ="$('#customers2').tableExport({type:'doc',escape:'false'});"><img src='img/icons/word.png' width="24"/> Word</a></li>                                            
                                            <li><a href="#" onClick ="$('#customers2').tableExport({type:'pdf',escape:'false'});"><img src='img/icons/pdf.png' width="24"/> PDF</a></li>
                                        </ul>
                                    </div>                                    
                                    
                                </div>
                                <div class="panel-body">
                                    <table id="customers2" class="table datatable">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Regstration No</th>
                                                <th>Name</th>
                                                <th>Course</th>
                                                <th>Telephone</th>
                                                <th>Email</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php
												include('dbconfig.php');
												
												//$sql = "SELECT `dateofactivity`, `student_id`, `activities`, `weeknumber`, `dateofentry` FROM `logbook` WHERE `student_id` = '".$id."' GROUP BY `dateofactivity`;";
												$sql = "SELECT `student_id`, `fname`, `lname`, `univ_supervisor_id`, `course`, `tel`, `email` FROM `student` WHERE univ_supervisor_id = '".$id."'";
												$result = mysqli_query($conn, $sql);
												$no = 0;
												
												while($row = mysqli_fetch_array($result)){
													$no++;
													$regno = $row['student_id'];
													$name = $row['lname']." ".$row['fname'];
													$course = $row['course'];
													$tel = $row['tel'];
													$email = $row['email'];
													
													echo	"<tr>";
													echo	"	<td>".$no."</td>";
													echo	"	<td class=\"\">".$regno."</td>";
													echo	"	<td>".$name."</td>";
													echo	"	<td style=\"width:100px\">".$course."</td>";
													echo	"	<td style=\"width:150px\">".$tel."</td>";
													echo	"	<td>".$email."</td>";
													echo	"</tr>";
												}
											?>
											
                                        </tbody>
                                    </table>                                    
                                    
                                </div>
                            </div>
                            <!-- END DATATABLE EXPORT -->                            
                            

                        </div>
                    </div>

                </div>         
                <!-- END PAGE CONTENT WRAPPER -->


</div>

<?php include "constants/page-scripts.php"; ?>
        <script type="text/javascript" src="html/js/plugins/datatables/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/tableexport/tableExport.js"></script>
		<script type="text/javascript" src="html/js/plugins/tableexport/jquery.base64.js"></script>
		<script type="text/javascript" src="html/js/plugins/tableexport/html2canvas.js"></script>
		<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
		<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/jspdf.js"></script>
		<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/base64.js"></script>    
</body>


</html>
