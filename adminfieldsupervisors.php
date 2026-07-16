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
      <title>Field Supervisors</title>            
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />

        <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
      <!-- END META SECTION -->

      <!-- CSS INCLUDE -->        
      <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
      <link rel="stylesheet" type="text/css" href="css/dashboard-modern.css?v=20260515a"/>
      <!-- EOF CSS INCLUDE -->                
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
            <div class="page-content-wrap">

               <div class="col-md-12 ">
                  <div class="panel panel-default">
                     <div class="panel-heading">                                
                        <h3 class="panel-title"><strong>Field supervisors</strong></h3>
      						<div class="pull-right">
       							<button class="btn btn-danger toggle" data-toggle="exportTable"><i class="fa fa-bars"></i> Export Data</button>
       							<!-- Edit modal trigger will be in table rows -->
      						</div> 
                     </div>
					 
      					<div class="panel-body pull-right" id="exportTable" style="display: none;">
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
                              <?php if(isset($_SESSION['msg']) && $_SESSION['msg'] !== ''): ?>
                              <?php $alertClass = (stripos($_SESSION['msg'], 'Error') === 0) ? 'danger' : 'success'; ?>
                              <div class="alert alert-<?php echo $alertClass; ?> alert-dismissable">
                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                 <?php echo htmlspecialchars($_SESSION['msg']); ?>
                              </div>
                              <?php unset($_SESSION['msg']); ?>
                              <?php endif; ?>

                        <table id="customers" class="table datatable">
                           <thead>
                              <tr>
                                 <th>ID</th>
                                 <th>Name</th>
                                 <th>Email</th>
                                 <th style="text-align:center;">Phone Number</th>
                                 <th>Organisation</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
   							
   							<?php
   								include('dbconfig.php');
   								
   								$sql = "SELECT `f_supervisor_id`, `fname`, `lname`, `organisation`, `tel`, `email`, `status`, `placement_id` FROM `fieldsupervisor`";
   								$result = mysqli_query($conn,$sql);
   								
   								while($row = mysqli_fetch_array($result)){
   									$superid = $row['f_supervisor_id'];
   									$name = $row['fname']." ".$row['lname'];
   									$email = $row['email'];
   									$phone = $row['tel'];
    									$organisation = $row['organisation'];
    									echo "<tr>";
    									echo "<td>".$superid."</td>";
    									echo "<td style=\"text-align:center; font-weight:bold;\">".$name."</td>";
    									echo "<td>".$email."</td>";
    									echo "<td style=\"text-align:center;\">".$phone."</td>";
    									echo "<td>".$organisation."</td>";
                              echo '<td><button type="button" class="btn btn-xs btn-warning btn-edit" 
        data-id="'.htmlspecialchars($superid).'" 
        data-fname="'.htmlspecialchars($row['fname']).'" 
        data-lname="'.htmlspecialchars($row['lname']).'" 
        data-email="'.htmlspecialchars($email).'" 
        data-tel="'.htmlspecialchars($phone).'" 
        data-organisation="'.htmlspecialchars($organisation).'">
         <span class="fa fa-pencil"></span> Edit</button>
         <form method="POST" action="admin_field_supervisor_action.php?id='.urlencode($id).'" style="display:inline-block; margin-left:6px;" onsubmit="return confirm(\'Delete this field supervisor?\');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="f_supervisor_id" value="'.htmlspecialchars($superid).'">
            <button type="submit" class="btn btn-xs btn-danger"><span class="fa fa-trash"></span> Delete</button>
         </form></td>';
    									echo "</tr>";
   								}
   							?>
                           </tbody>
                        </table>

                        <!-- Edit Field Supervisor Modal -->
                        <div class="modal fade" id="editFieldSupervisorModal" tabindex="-1" role="dialog" aria-hidden="true">
                           <div class="modal-dialog">
                              <div class="modal-content">
                                 <form method="POST" action="admin_field_supervisor_action.php?id=<?php echo urlencode($id); ?>">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="f_supervisor_id" id="edit_f_supervisor_id" value="">
                                    <div class="modal-header">
                                       <h4 class="modal-title">Edit Field Supervisor</h4>
                                    </div>
                                    <div class="modal-body">
                                       <div class="form-group">
                                          <label for="edit_fname">First Name</label>
                                          <input type="text" name="fname" id="edit_fname" class="form-control" required>
                                       </div>
                                       <div class="form-group">
                                          <label for="edit_lname">Last Name</label>
                                          <input type="text" name="lname" id="edit_lname" class="form-control" required>
                                       </div>
                                       <div class="form-group">
                                          <label for="edit_email">Email</label>
                                          <input type="email" name="email" id="edit_email" class="form-control" required>
                                       </div>
                                       <div class="form-group">
                                          <label for="edit_tel">Phone</label>
                                          <input type="text" name="tel" id="edit_tel" class="form-control" required>
                                       </div>
                                       <div class="form-group">
                                          <label for="edit_organisation">Organisation</label>
                                          <input type="text" name="organisation" id="edit_organisation" class="form-control" required>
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
                     </div>
                  </div>
               </div>
            
            <!-- END PAGE CONTENT WRAPPER -->                                                
         </div>            
         <!-- END PAGE CONTENT -->
      </div>
      <!-- END PAGE CONTAINER -->

      <!-- MESSAGE BOX-->

      <!-- END MESSAGE BOX-->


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
   <!-- END SCRIPTS -->      
<script>
   $(document).ready(function() {
      $('.btn-edit').on('click', function () {
         $('#edit_f_supervisor_id').val($(this).data('id'));
         $('#edit_fname').val($(this).data('fname'));
         $('#edit_lname').val($(this).data('lname'));
         $('#edit_email').val($(this).data('email'));
         $('#edit_tel').val($(this).data('tel'));
         $('#edit_organisation').val($(this).data('organisation'));
         $('#editFieldSupervisorModal').modal('show');
      });
   });
</script>
</html>






