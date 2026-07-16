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
      <title>Students</title>            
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

            <?php
               include('dbconfig.php');

               function adminColumnExists($conn, $tableName, $columnName) {
                  $checkSql = "SHOW COLUMNS FROM `".mysqli_real_escape_string($conn, $tableName)."` LIKE '".mysqli_real_escape_string($conn, $columnName)."'";
                  $checkRes = mysqli_query($conn, $checkSql);
                  return $checkRes && mysqli_num_rows($checkRes) > 0;
               }

               if (!adminColumnExists($conn, 'internplacement', 'placement_end_date')) {
                  mysqli_query($conn, "ALTER TABLE `internplacement` ADD `placement_end_date` DATE NULL AFTER `location`");
               }
               if (!adminColumnExists($conn, 'internplacement', 'attachment_letter_path')) {
                  mysqli_query($conn, "ALTER TABLE `internplacement` ADD `attachment_letter_path` VARCHAR(255) NULL AFTER `placement_end_date`");
               }
               if (!adminColumnExists($conn, 'internplacement', 'attachment_letter_name')) {
                  mysqli_query($conn, "ALTER TABLE `internplacement` ADD `attachment_letter_name` VARCHAR(255) NULL AFTER `attachment_letter_path`");
               }

               if (!adminColumnExists($conn, 'student', 'internship_report_path')) {
                  mysqli_query($conn, "ALTER TABLE `student` ADD `internship_report_path` VARCHAR(255) NULL AFTER `placement_id`");
               }
               if (!adminColumnExists($conn, 'student', 'placement_letter_path')) {
                  mysqli_query($conn, "ALTER TABLE `student` ADD `placement_letter_path` VARCHAR(255) NULL AFTER `placement_id`");
               }
               if (!adminColumnExists($conn, 'student', 'placement_letter_name')) {
                  mysqli_query($conn, "ALTER TABLE `student` ADD `placement_letter_name` VARCHAR(255) NULL AFTER `placement_letter_path`");
               }
               if (!adminColumnExists($conn, 'student', 'internship_report_name')) {
                  mysqli_query($conn, "ALTER TABLE `student` ADD `internship_report_name` VARCHAR(255) NULL AFTER `internship_report_path`");
               }
               if (!adminColumnExists($conn, 'student', 'internship_report_submitted_at')) {
                  mysqli_query($conn, "ALTER TABLE `student` ADD `internship_report_submitted_at` DATETIME NULL AFTER `internship_report_name`");
               }
            ?>

				<div class="col-md-12">
                  <div class="panel panel-default">
                     <div class="panel-heading">
                        <h3 class="panel-title">Placement Letters and Internship Report Submissions</h3>
                           <div class="pull-right">
                              <span id="exportStudentsCount" class="label label-info" style="margin-right:8px;">Total students: -</span>
                              <button class="btn btn-default btn-sm" id="exportStudentsExcel" type="button"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                              <button class="btn btn-danger btn-sm" id="exportStudentsPdf" type="button"><i class="fa fa-file-pdf-o"></i> Export PDF</button>
                           </div>
                     </div>
                     <div class="panel-body">
                           <table id="studentsExportTable" class="table datatable">
                           <thead>
                              <tr>
                                 <th>Student</th>
                                 <th>RegNo</th>
                                 <th>Organisation</th>
                                 <th>Placement End Date</th>
                                 <th>Placement Letter</th>
                                 <th>Internship Report</th>
                                 <th>Submitted At</th>
                              </tr>
                           </thead>
                           <tbody>
                           <?php
                                $sql3 = "SELECT s.student_id, s.fname, s.lname, p.organisationname, p.placement_end_date,
                                       COALESCE(NULLIF(s.placement_letter_path, ''), p.attachment_letter_path) AS attachment_letter_path,
                                       COALESCE(NULLIF(s.placement_letter_name, ''), p.attachment_letter_name) AS attachment_letter_name,
                                       s.internship_report_path, s.internship_report_name, s.internship_report_submitted_at
                                     FROM student s
                                     LEFT JOIN internplacement p ON p.placement_id = s.placement_id
                                     ORDER BY s.lname, s.fname";
                              $result3 = mysqli_query($conn, $sql3);

                              if ($result3) {
                                 while ($row = mysqli_fetch_assoc($result3)) {
                                    $studentName = trim(((string)$row['fname'])." ".((string)$row['lname']));
                                    $regNo = (string)$row['student_id'];
                                    $org = (string)$row['organisationname'];
                                    $endDate = isset($row['placement_end_date']) && trim((string)$row['placement_end_date']) !== '' ? (string)$row['placement_end_date'] : '-';

                                    $letterPath = isset($row['attachment_letter_path']) ? trim((string)$row['attachment_letter_path']) : '';
                                    $letterName = isset($row['attachment_letter_name']) ? trim((string)$row['attachment_letter_name']) : '';
                                    $letterHtml = '-';
                                    if ($letterPath !== '') {
                                       $displayLetter = $letterName !== '' ? $letterName : basename($letterPath);
                                       $letterHtml = '<a href="'.htmlspecialchars($letterPath).'" target="_blank" rel="noopener noreferrer">'.htmlspecialchars($displayLetter).'</a>';
                                    }

                                    $reportPath = isset($row['internship_report_path']) ? trim((string)$row['internship_report_path']) : '';
                                    $reportName = isset($row['internship_report_name']) ? trim((string)$row['internship_report_name']) : '';
                                    $reportHtml = '-';
                                    if ($reportPath !== '') {
                                       $displayReport = $reportName !== '' ? $reportName : basename($reportPath);
                                       $reportHtml = '<a href="'.htmlspecialchars($reportPath).'" target="_blank" rel="noopener noreferrer">'.htmlspecialchars($displayReport).'</a>';
                                    }

                                    $submittedAt = isset($row['internship_report_submitted_at']) && trim((string)$row['internship_report_submitted_at']) !== '' ? (string)$row['internship_report_submitted_at'] : '-';

                                    echo '<tr>';
                                    echo '<td>'.htmlspecialchars($studentName).'</td>';
                                    echo '<td>'.htmlspecialchars($regNo).'</td>';
                                    echo '<td>'.htmlspecialchars($org).'</td>';
                                    echo '<td>'.htmlspecialchars($endDate).'</td>';
                                    echo '<td>'.$letterHtml.'</td>';
                                    echo '<td>'.$reportHtml.'</td>';
                                    echo '<td>'.htmlspecialchars($submittedAt).'</td>';
                                    echo '</tr>';
                                 }
                              }
                           ?>
                           </tbody>
                        </table>
                        <table id="studentsExportAllTable" class="table" style="display:none;">
                           <thead>
                              <tr>
                                 <th>Student</th>
                                 <th>RegNo</th>
                                 <th>Organisation</th>
                                 <th>Placement End Date</th>
                                 <th>Placement Letter</th>
                                 <th>Internship Report</th>
                                 <th>Submitted At</th>
                              </tr>
                           </thead>
                           <tbody></tbody>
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
  
   <script type="text/javascript" src="html/js/plugins/datatables/jquery.dataTables.min.js"></script>   
   <script type="text/javascript" src="html/js/plugins/tableexport/tableExport.js"></script>
   <script type="text/javascript" src="html/js/plugins/tableexport/jquery.base64.js"></script>
   <script type="text/javascript" src="html/js/plugins/tableexport/html2canvas.js"></script>
   <script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
   <script type="text/javascript" src="html/js/plugins/tableexport/jspdf/jspdf.js"></script>
   <script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/base64.js"></script>

   
   <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-select.js"></script>
  
   <!-- END THIS PAGE PLUGINS -->       

   <!-- START TEMPLATE -->
   <!--   <script type="text/javascript" src="html/js/settings.js"></script>-->

   <script type="text/javascript" src="html/js/plugins.js"></script>        
   <script type="text/javascript" src="html/js/actions.js"></script>        

   <script type="text/javascript">
   $(function () {
      function escapeHtml(value) {
         return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
      }

      function exportAllStudents(type, buttonSelector) {
         var $button = $(buttonSelector);
         var originalText = $button.html();
         $button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Preparing...');

         $.ajax({
            url: 'adminstudents-export-data.php',
            method: 'GET',
            dataType: 'json',
            cache: false
         }).done(function (payload) {
            if (!payload || !payload.ok || !Array.isArray(payload.rows)) {
               alert((payload && payload.error) ? payload.error : 'Could not load all students for export.');
               return;
            }

            var totalStudents = payload.rows.length;
            $('#exportStudentsCount').text('Total students: ' + totalStudents);
            $button.html('<i class="fa fa-spinner fa-spin"></i> Exporting ' + totalStudents + '...');

            var html = '';
            payload.rows.forEach(function (row) {
               html += '<tr>'
                  + '<td>' + escapeHtml(row.student || '-') + '</td>'
                  + '<td>' + escapeHtml(row.reg_no || '-') + '</td>'
                  + '<td>' + escapeHtml(row.organisation || '-') + '</td>'
                  + '<td>' + escapeHtml(row.placement_end_date || '-') + '</td>'
                  + '<td>' + escapeHtml(row.placement_letter || '-') + '</td>'
                  + '<td>' + escapeHtml(row.internship_report || '-') + '</td>'
                  + '<td>' + escapeHtml(row.submitted_at || '-') + '</td>'
                  + '</tr>';
            });

            $('#studentsExportAllTable tbody').html(html);
            $('#studentsExportAllTable').tableExport({
               type: type,
               escape: false,
               tableName: 'all_students_with_registration_numbers'
            });
         }).fail(function () {
            alert('Could not load all students for export.');
         }).always(function () {
            $button.prop('disabled', false).html(originalText);
         });
      }

      $('#exportStudentsExcel').on('click', function () {
         exportAllStudents('excel', '#exportStudentsExcel');
      });

      $('#exportStudentsPdf').on('click', function () {
         exportAllStudents('pdf', '#exportStudentsPdf');
      });

      // Preload count for quick visibility when page opens.
      $.ajax({
         url: 'adminstudents-export-data.php',
         method: 'GET',
         dataType: 'json',
         cache: false
      }).done(function (payload) {
         if (payload && payload.ok && Array.isArray(payload.rows)) {
            $('#exportStudentsCount').text('Total students: ' + payload.rows.length);
         }
      });
   });
   </script>
   <!-- END TEMPLATE -->
   <!-- END SCRIPTS -->      
</html>






