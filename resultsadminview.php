<?php
include 'inactivity.php';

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

<html>

<head>
	<?php include "constants/head.php"; ?>
</head>

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>


<body>

	<div class="page-container">

		<div class="page-sidebar">

			<?php include "constants/admin.php"; ?>

		</div>

		<div class="page-content">
			<?php include "constants/topbar.php"; ?>
				
			<!-- START BREADCRUMB -->
			<ul class="breadcrumb">
				<li><a href="#">Home</a></li>                    
				<li class="active">View Marks</li>
			</ul>
			<!-- END BREADCRUMB -->   
			
			<!-- PAGE CONTENT WRAPPER -->
            <div class="page-content-wrap">

               <div class="col-md-12 ">
                  <div class="panel panel-default">
                     <div class="panel-heading">                                
                        <h3 class="panel-title"><strong>Internship Marks</strong></h3>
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

								$answerExpr = array();
								for ($i = 1; $i <= 14; $i++) {
									$column = 'answer'.$i;
									$answerExpr[] = markColumnExists($conn, $column) ? "COALESCE(m.`".$column."`,0) AS `".$column."`" : "0 AS `".$column."`";
								}

								$chapterExpr = array();
								for ($i = 1; $i <= 4; $i++) {
									$column = 'chapter'.$i;
									$chapterExpr[] = markColumnExists($conn, $column) ? "COALESCE(m.`".$column."`,0) AS `".$column."`" : "0 AS `".$column."`";
								}

								$refColumn = markColumnExists($conn, 'reference') ? 'reference' : (markColumnExists($conn, 'references') ? 'references' : '');
								$otherColumn = markColumnExists($conn, 'others') ? 'others' : (markColumnExists($conn, 'other') ? 'other' : '');
								$refExpr = $refColumn !== '' ? "COALESCE(m.`".$refColumn."`,0)" : "0";
								$otherExpr = $otherColumn !== '' ? "COALESCE(m.`".$otherColumn."`,0)" : "0";

								$sql = "SELECT s.`student_id`, s.`fname`, s.`lname`,
														".implode(", ", $answerExpr).",
														".implode(", ", $chapterExpr).",
												".$refExpr." AS report_references, ".$otherExpr." AS report_others
										FROM `student` s
										LEFT JOIN `mark` m ON m.`student_id` = s.`student_id`
										ORDER BY s.`student_id`";

								$result = mysqli_query($conn,$sql);
								if (!$result) {
									echo '<tr><td colspan="5" style="text-align:center;">No marks data available right now.</td></tr>';
								} else {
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
