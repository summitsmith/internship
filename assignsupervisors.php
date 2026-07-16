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
      <title>Student Allocation</title>            
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />

      <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
      <!-- END META SECTION -->

      <!-- CSS INCLUDE -->        
      <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
			<link rel="stylesheet" type="text/css" href="css/dashboard-modern.css?v=20260515a"/>
      <style>
        .allocation-ui .panel,
        .allocation-ui .widget {
          border-radius: 12px;
          border: 1px solid #dbe2ea;
          box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }
        .allocation-ui .widget-title {
          font-size: 22px;
          font-weight: 700;
          color: #183153;
          text-transform: uppercase;
        }
        .allocation-ui .widget-subtitle {
          color: #425466;
        }
        .allocation-ui .panel-heading {
          border-top-left-radius: 12px;
          border-top-right-radius: 12px;
        }
        .allocation-ui .panel-title {
          font-size: 24px;
          font-weight: 600;
          color: #183153;
        }
        .allocation-ui .allocation-header {
          display: flex;
          gap: 12px;
          align-items: center;
          justify-content: space-between;
          flex-wrap: wrap;
        }
        .allocation-ui .allocation-header .form-control,
        .allocation-ui .allocation-header .btn {
          height: 44px;
        }
        .allocation-ui .alloc-table thead th {
          background: #eef3f8;
          color: #2f4868;
          font-size: 16px;
          font-weight: 700;
          border-bottom: 1px solid #dbe2ea;
        }
        .allocation-ui .alloc-table tbody td {
          vertical-align: middle;
          font-size: 14px;
          color: #2c3e50;
        }
        .allocation-ui .select-all-wrap {
          display: flex;
          align-items: center;
          gap: 8px;
          font-weight: 600;
          color: #2f4868;
        }
        .allocation-ui input[type="checkbox"] {
          width: 18px;
          height: 18px;
          cursor: pointer;
        }
        .allocation-ui .action-btn {
          border-radius: 24px;
          padding-left: 16px;
          padding-right: 16px;
        }
        @media (max-width: 991px) {
          .allocation-ui .allocation-header {
            align-items: stretch;
          }
          .allocation-ui .allocation-header .form-control,
          .allocation-ui .allocation-header .btn {
            width: 100%;
          }
        }
      </style>
      <!-- EOF CSS INCLUDE -->  
		<script>
			function myfunction(regno, action){
				if(action == "assign")
					//alert("assign "+regno+" to supervisor");
					document.getElementById('reg').value = regno;
				if(action == "unassign"){
					//alert("unassign "+regno+" to supervisor");
					$.get("unassignone.php?reg="+regno+"&id=<?php echo $id;?>", function(data){
					 	location.reload();
					});
				}
			}
		</script>
   </head>
   <body>
      <!-- START PAGE CONTAINER -->
      <div class="page-container">

         <!-- START PAGE SIDEBAR -->
         <div class="page-sidebar">
            <!-- START X-NAVIGATION -->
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

            </ul>
            <!-- END BREADCRUMB -->

            <!-- PAGE CONTENT WRAPPER -->
	            <div class="page-content-wrap allocation-ui">
					<div class="row">
					<div class="col-md-12">

					<div class="widget widget-default widget-item-icon">
						<div class="widget-item-left">
							<span class="glyphicon glyphicon-save"></span>
						</div>
						<div class="widget-data">						
							<div class="widget-title">Import</div>
							<div class="widget-subtitle"><strong>Student Allocation List</strong></div>
							<!--<div class="widget-subtitle">-->Import a CVS file whose column names are of this order 
																	<code>Student Registration Number</code>,
																	<code>Student Name</code>,
																	<code>University Supervisor ID</code>,
																	<code>University Supervisor Name</code>
							<!--</div>-->
							<div class="" style="opacity:1;">
								<form role="form" class="form-horizontal">
									<input type="file" class="fileinput" name="filename1" id="filename1"/>
									<input type="submit" class="btn btn-info" name="submit"/>
								</form>
							</div>
						</div>                          
					</div>

					</div>
					</div>
					
					<div class="row">
					<div class="col-md-6">

					<div class="panel panel-default">

						<form method="POST" action="saveassign.php?id=<?php echo $id;?>">

							<div class="panel-heading allocation-header">
							  	<div class="allocation-header" style="width: 100%;">
		                                <select name= "supervisor" class="form-control select">
		                                    <option value="">Select Supervisor</option>

											<?php
											//load all university supervisors
											include('dbconfig.php');
											$sql = "SELECT * FROM `universitysupervisor`";
											$result = mysqli_query($conn,$sql);
											
												while($row = mysqli_fetch_array($result)){
													$name = $row['fname']." ".$row['lname'];
													$supervisorId = $row['univ_supervisor_id'];
													
													echo 		"<option value=\"$supervisorId\" class=\"mail-user\">".$name."</option>";
						
													
												}
										?>
	                                </select>
	                            </div>
								
									<input type="submit" class="btn btn-info" name="submit" value="Assign these Students"/>
									</div>

							<div class="panel-heading">
	                                                       
								<h3 class="pull-right panel-title">Students without Supervisors</h3>
								<div class="pull-left select-all-wrap">
	                                <input type="checkbox" id="select-all-students" />
									<label for="select-all-students" style="margin:0;">Select All</label>
								</div> 
							</div>
								<div class="panel-body">
									<input name="reg" id="reg" hidden="" />
									
	                                
										<table id="studentsWithoutSupTable" class="table datatable alloc-table">
											<thead>
												<tr>
													<th style="width: 70px;">Select</th>
													<th>Student Name</th>
													<th>Registration No.</th>
													<th>Program</th>
													<th>Telephone</th>
												</tr>
											</thead>
											<tbody>
											
											<?php
												include('dbconfig.php');
												
												//$sql = "SELECT `f_supervisor_id`, `fname`, `lname`, `organisation`, `tel`, `email`, `status`, `placement_id` FROM `fieldsupervisor`";
												$sql = "SELECT * FROM `student` WHERE `univ_supervisor_id` IS NULL OR univ_supervisor_id = ''";
												$result = mysqli_query($conn,$sql);
												
												while($row = mysqli_fetch_array($result)){
													$name = $row['fname']." ".$row['lname'];
													$regno = $row['student_id'];
													$course1 = $row['course'];
														$tel = $row['tel'];
														
														echo	"<tr>";
														echo		"<td><input type=\"checkbox\" class=\"student-select\" name=\"regs[]\" value=\"".$regno."\"></td>";
														echo 		"<td>".$name."</td>";
														echo		"<td>".$regno."</td>";
														echo		"<td>".$course1."</td>";
														echo		"<td>".$tel."</td>";
														/*echo		"<td><div class=\"btn-group btn-group-sm\"><button onclick=\"myfunction('".$regno."','assign')\" data-box=\"#mb-signout\" class=\"btn btn-default btn-rounded mb-control\">Assign</button></div></td>";*/
														
														
													echo	"</tr>";
												}
											?>
											<!-- <a href="#" class="mb-control" data-box="#mb-signout"><span class="fa fa-sign-out"></span></a>-->
										</tbody>
									</table>
								
							</div>


					        <!-- MESSAGE BOX-->
					        <div class="message-box animated info fadeIn" id="mb-signout">
					            <div class="mb-container">
					                <div class="mb-middle">
			                			
					                    <div class="mb-title"><span class="fa fa-sign-out"></span> Assign <strong>Student</strong> To :</div>
					                    <div class="mb-content">                                                          
					                        <div class="form-group">
					                            <label class="col-md-3 control-label"></label>
					                            <div class="col-md-9">                                                                                
					                                <select class="form-control select" onchange="secondFunction()" name="superid" id="superid" data-live-search="true">
					                                	<option></option>
					                                	<?php
					                                		include('dbconfig.php');
					                                		//$supervisorid = "";
					                                		$sql2 = "SELECT `univ_supervisor_id`, `fname`, `lname` FROM `universitysupervisor`";
					                                		$results2 = mysqli_query($conn,$sql2);

					                                		while($row = mysqli_fetch_array($results2)){
					                                			$name = $row['fname']." ".$row['lname'];
					                                			$supervisorid = $row['univ_supervisor_id'];

					                                			echo "<option=".$supervisorid."> <span class=\"pull-left\">$supervisorid </span><span style=\"color:#555;\" class=\"pull-right\">".$name."</span></option>";
					                                		}
					                                	?>
					                                </select>
					                            </div>
					                        </div>             
					                        <!--<p>Press No if youwant to continue work. Press Yes to logout current user.</p>-->
					                    </div>
					                    <div class="mb-footer">
					                        <div class="pull-right">
					                            <button class="btn btn-default btn-lg mb-control-close">Cancel</button>
					                            <button type="submit" class="btn btn-success btn-lg ">Assign | Save</button>
					                        </div>
					                    </div>
					                </div>
					            </div>
					        </div>
					        <!-- END MESSAGE BOX-->
					    </form>
					</div>
				</div>
				
					<div class="col-md-6">

					<div class="panel panel-default">
						<div class="panel-heading">                                
							<h3 class="panel-title">Students with Supervisors</h3>
							<div class="pull-right">
								<form action="unassignall.php" method="get">
									<input type="submit" value="Un-Assign All" class="btn btn-danger">
								</form>
							</div>  
						</div>
						 
						<div class="panel-body">
								<table id="studentsWithSupTable" class="table datatable alloc-table">
								<thead>
									<tr>
										<th>Student Name</th>
										<th>Supervisor Name</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									
									<?php
										include('dbconfig.php');
										
									//	$sql = "SELECT `f_supervisor_id`, `fname`, `lname`, `organisation`, `tel`, `email`, `status`, `placement_id` FROM `fieldsupervisor`";
										$sql = "SELECT * FROM (
													SELECT `student_id`, `fname` as stfname, `lname` as stlname, `univ_supervisor_id` FROM `student` WHERE `univ_supervisor_id` IS NOT NULL AND univ_supervisor_id != '')x
															LEFT JOIN
																universitysupervisor d ON x.univ_supervisor_id = d.univ_supervisor_id;";

							/*
   								$sql = "SELECT * FROM (
                                                            SELECT drugid, SUM(quantity) AS quantity, SUM(amount) AS totalsales, SUM(profit) AS profit FROM sales 
                                                            GROUP BY drugid)x
                                                                LEFT JOIN 
                                                                    drugs d ON x.drugid = d.drugid;";*/
										$result = mysqli_query($conn,$sql);
										
										while($row = mysqli_fetch_array($result)){
											$name = $row['stfname']." ".$row['stlname'];
											$supername = $row['fname']." ".$row['lname'];
											//$email = $row['univ_supervisor_id'];
											$regno = $row['student_id'];
											
											echo	"<tr>";
											echo		"<td>".$name."</td>";
											echo		"<td>".$supername."</td>";
												echo		"<td><div class=\"btn-group btn-group-sm\"><button onclick=\"myfunction('".$regno."','unassign')\" class=\"btn btn-danger btn-rounded action-btn\" type=\"button\">Un-Assign</button></div>";
												echo	"</tr>";
										}
									?>
								</tbody>
							</table>
						</div>
					</div>
					</div>
				</div>
				
            <!-- END PAGE CONTENT WRAPPER -->                                                
         </div>            
         <!-- END PAGE CONTENT -->
      </div>
      <!-- END PAGE CONTAINER -->


   </body>	
   <!-- START SCRIPTS -->
   <!-- START PLUGINS -->
   <script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
   <script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>

   <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>                
   <!-- END PLUGINS -->

   <!-- THIS PAGE PLUGINS -->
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
   <!-- END THIS PAGE PLUGINS -->       

   <!-- START TEMPLATE -->
<!--   <script type="text/javascript" src="html/js/settings.js"></script>-->

	   <script type="text/javascript" src="html/js/plugins.js"></script>        
	   <script type="text/javascript" src="html/js/actions.js"></script>        
	   <!-- END TEMPLATE -->
	   <script>
	     (function($){
	       function updateSelectAllState() {
	         var $boxes = $("#studentsWithoutSupTable .student-select");
	         var $checked = $boxes.filter(":checked");
	         $("#select-all-students").prop("checked", $boxes.length > 0 && $boxes.length === $checked.length);
	       }
	       
	       $(document).on("change", "#select-all-students", function(){
	         var isChecked = $(this).is(":checked");
	         $("#studentsWithoutSupTable .student-select").prop("checked", isChecked);
	       });
	       
	       $(document).on("change", "#studentsWithoutSupTable .student-select", function(){
	         updateSelectAllState();
	       });
	       
	       $(document).ready(function(){
	         updateSelectAllState();
	         if ($.fn.dataTable) {
	           $("#studentsWithoutSupTable").on("draw.dt", function(){
	             updateSelectAllState();
	           });
	         }
	       });
	     })(jQuery);
	   </script>
	   <!-- END SCRIPTS -->      

</html>
