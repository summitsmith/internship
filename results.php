<?php require_once 'constants/uni-session-init.php'; ?>


<html>

<head>

	<?php include "constants/head.php"; ?>
	<link rel="stylesheet" href="css/university-layout-bridge.css?v=20260517b"/>

</head>

<link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
	<script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>


<body>

	<div class="page-container">

		<div class="page-sidebar">

			<?php include "constants/sidebar-modern.php"; ?>

		</div>

		<div class="page-content">
			<?php include "constants/header-modern.php"; ?>
				
			<!-- START BREADCRUMB -->
			<?php include('constants/universitybreadscrumb.php');?>
			<!-- END BREADCRUMB -->   
			
			<!-- PAGE CONTENT WRAPPER -->
            <div class="page-content-wrap">

               <div class="col-md-12 ">
                  <div class="panel panel-default">
                     <div class="panel-heading">                                
                        <h3 class="panel-title"><strong>Student Internship Marks</strong></h3>
      						<div class="pull-right">
      							<button class="btn btn-danger toggle" data-toggle="exportTable"><i class="fa fa-bars"></i> Export Data</button>
      						</div> 
                     </div>
					 
      					<div class="panel-body pull-right" id="exportTable" style="display: none;">
      						<div class="row">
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
                        <table id="customers" class="table datatable">
                           <thead>
                              <tr>
                                 <th>Registration Number</th>
                                 <th>Name</th>
                                 <th style="text-align: left;">Field Assessment Score <span class="help-block">Out of 50</span></th>
                                 <th style="text-align: left;">Internship Report Score <span class="help-block">Out of 50</span></th>
                                 <th style="font-weight: bold; text-align: center;">TOTAL <span class="help-block">Out of 100</span></th>
                              </tr>
                           </thead>
                           <tbody>
   							
							<?php
								include('dbconfig.php');

								function markColumnExists($conn, $columnName) {
									$checkSql = "SHOW COLUMNS FROM `mark` LIKE '".mysqli_real_escape_string($conn, $columnName)."'";
									$checkResult = mysqli_query($conn, $checkSql);
									return $checkResult && mysqli_num_rows($checkResult) > 0;
								}

								$refColumn = markColumnExists($conn, 'reference') ? 'reference' : (markColumnExists($conn, 'references') ? 'references' : '');
								$otherColumn = markColumnExists($conn, 'others') ? 'others' : (markColumnExists($conn, 'other') ? 'other' : '');
								$refExpr = $refColumn !== '' ? "COALESCE(m.`".$refColumn."`,0)" : "0";
								$otherExpr = $otherColumn !== '' ? "COALESCE(m.`".$otherColumn."`,0)" : "0";

								$safeSupervisorId = mysqli_real_escape_string($conn, $id);
								$sql = "SELECT s.`student_id`, s.`fname`, s.`lname`,
												COALESCE(m.`answer1`,0) AS answer1, COALESCE(m.`answer2`,0) AS answer2, COALESCE(m.`answer3`,0) AS answer3, COALESCE(m.`answer4`,0) AS answer4,
												COALESCE(m.`answer5`,0) AS answer5, COALESCE(m.`answer6`,0) AS answer6, COALESCE(m.`answer7`,0) AS answer7, COALESCE(m.`answer8`,0) AS answer8,
												COALESCE(m.`answer9`,0) AS answer9, COALESCE(m.`answer10`,0) AS answer10, COALESCE(m.`answer11`,0) AS answer11, COALESCE(m.`answer12`,0) AS answer12,
												COALESCE(m.`answer13`,0) AS answer13, COALESCE(m.`answer14`,0) AS answer14,
												COALESCE(m.`chapter1`,0) AS chapter1, COALESCE(m.`chapter2`,0) AS chapter2, COALESCE(m.`chapter3`,0) AS chapter3, COALESCE(m.`chapter4`,0) AS chapter4,
												".$refExpr." AS report_references, ".$otherExpr." AS report_others
										FROM `student` s
										LEFT JOIN `mark` m ON m.`student_id` = s.`student_id`
										WHERE s.`univ_supervisor_id` = '".$safeSupervisorId."'
										ORDER BY s.`lname`, s.`fname`";

								$result = mysqli_query($conn,$sql);
								while($row = mysqli_fetch_array($result)){
									$regno = $row['student_id'];
									$name = trim($row['fname']." ".$row['lname']);

									$assessmentRaw = (
										(int)$row['answer1'] + (int)$row['answer2'] + (int)$row['answer3'] + (int)$row['answer4'] +
										(int)$row['answer5'] + (int)$row['answer6'] + (int)$row['answer7'] + (int)$row['answer8'] +
										(int)$row['answer9'] + (int)$row['answer10'] + (int)$row['answer11'] + (int)$row['answer12'] +
										(int)$row['answer13'] + (int)$row['answer14']
									);
									$assessment = round(($assessmentRaw/70)*50 , 0);

									$report = (int)$row['chapter1'] + (int)$row['chapter2'] + (int)$row['chapter3'] + (int)$row['chapter4'] + (int)$row['report_references'] + (int)$row['report_others'];
									$totalmark = round($assessment+$report, 0);

									echo	"<tr>";
									echo		"<td>".htmlspecialchars($regno)."</td>";
									echo		"<td style=\"text-align:left;\">".htmlspecialchars($name)."</td>";
									echo		"<td style=\"text-align:left;\">".$assessment."</td>";
									echo		"<td style=\"text-align:left;\">".$report."</td>";
									echo		"<td style=\"text-align:center;\">".$totalmark."</td>";
									echo	"</tr>";
								}
   							?>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            
            <!-- END PAGE CONTENT WRAPPER -->                                                
         </div>  
						
			<!-- END PAGE CONTENT WRAPPER -->    			
		</div>
	</div>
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

</html>
