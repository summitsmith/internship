<?php 
    include "inactivity.php";
    if (!isset($_SESSION['id'])) {
        header("Location:index.php");
        exit;
    }
    $id = trim((string)$_SESSION['id']);
    if ($id === '') {
        header("Location:index.php");
        exit;
    }
    $_SESSION["id"] = $id;

    include('dbconfig.php');
    $idSafe = mysqli_real_escape_string($conn, $id);

?>


<html>

<head>

	<?php include "constants/head.php"; ?>
    <link rel="stylesheet" href="css/student-layout-bridge.css?v=20260515a"/>

	<script type="text/javascript">

            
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
		                <h5 class="pull-right panel-title" id="headname"> My Logbook Activities</h5>   	                
		            </div>
		            <div class="panel-body col-md-12" id="studentdisplay" style=\"width:100%;\">
	            	    <div class="panel panel-default content-frame" style=\"width:100%;\">
                            <div id="contentdiv">
                                
                            </div>   
                            <div id="tabactivities" class="tabs" style=\"width:100%;\">
                                <ul class="nav nav-tabs">
                                    <li class="active"><a href="#week1" data-toggle="tab">Week 1</a></li>
                                    <li><a href="#week2" data-toggle="tab">Week 2</a></li>
                                    <li><a href="#week3" data-toggle="tab">Week 3</a></li>
                                    <li><a href="#week4" data-toggle="tab">Week 4</a></li>
                                    <li><a href="#week5" data-toggle="tab">Week 5</a></li>
                                    <li><a href="#week6" data-toggle="tab">Week 6</a></li>
                                    <li><a href="#week7" data-toggle="tab">Week 7</a></li>
                                    <li><a href="#week8" data-toggle="tab">Week 8</a></li>
                                    <li><a href="#week9" data-toggle="tab">Week 9</a></li>
                                    <li><a href="#week10" data-toggle="tab">Week 10</a></li>
                                    <li><a href="#week11" data-toggle="tab">Week 11</a></li>
                                    <li><a href="#week12" data-toggle="tab">Week 12</a></li>
                                   
                                </ul>                    
                                <div class="panel-body tab-content" style=\"width:100%;\">

                                        
                                    <?php
                                        //$num = 0;
                                        for($i=1; $i<=12; $i++){
                                            if($i ==1){
                                                $state = "active";
                                            }   
                                            else{
                                                $state= "";
                                            }
                                            echo "<div class=\"tab-pane $state\" id=\"week$i\">";
                                            echo "  <div class=\"list-group\">";
                                                                                 
                                                $mystatement = "SELECT * FROM `logbook` WHERE `student_id`='".$idSafe."' 
                                                    AND `weeknumber`= 'Week $i' 
                                                    ORDER BY `dateofactivity`;";

                                                $result = mysqli_query($conn, $mystatement);    
                                                //$j = $num;
                                                while($row = mysqli_fetch_array($result)){
                                                    $date = $row['dateofactivity'];
                                                    $dateofentry = $row['weeknumber'];
                                                    $activities = $row['activities'];
                                                    $activityid = $row['id'];
                                                    $attachmentPath = isset($row['attachment_path']) ? trim((string)$row['attachment_path']) : '';
                                                    $attachmentName = isset($row['attachment_name']) ? trim((string)$row['attachment_name']) : '';
                                                    if ($attachmentName === '' && $attachmentPath !== '') {
                                                        $attachmentName = basename($attachmentPath);
                                                    }
                                                    $attachmentUrl = htmlspecialchars(str_replace('\\', '/', $attachmentPath), ENT_QUOTES, 'UTF-8');
                                                    $attachmentLabel = htmlspecialchars($attachmentName, ENT_QUOTES, 'UTF-8');
                                                    $attachmentExt = strtolower(pathinfo($attachmentName, PATHINFO_EXTENSION));
                                                    $isImageAttachment = in_array($attachmentExt, array('jpg', 'jpeg', 'png', 'bmp', 'gif', 'webp'), true);
                                                    $attachmentTypeLabel = strtoupper($attachmentExt);
                                                    if ($isImageAttachment) {
                                                        $attachmentTypeLabel = 'IMAGE';
                                                    } else if ($attachmentExt === 'pdf') {
                                                        $attachmentTypeLabel = 'PDF';
                                                    } else if ($attachmentExt === 'doc' || $attachmentExt === 'docx') {
                                                        $attachmentTypeLabel = 'DOC';
                                                    } else if ($attachmentExt === 'xls' || $attachmentExt === 'xlsx') {
                                                        $attachmentTypeLabel = 'XLS';
                                                    }
                                                  /*  
                                                    echo "<div class=\"messages messages-img\">";
                                                    echo "  <strong class=\"pull-right\">$date <span class=\"fa fa-angle-double-right\"></span> $dateofentry</strong>"; 
                                                    echo "  <div class=\"item item-visible\">";                                                     
                                                    echo "      <div class=\"image\" style=\"padding-top:15px;\">";
                                                    echo "          <button class=\"btn btn-round btn-info btn-xs btn-default pull-right mb-control\" id=\"mb-control$i\" onclick=\"myfunction('$activityid','$dateofentry','$date')\"><span class=\"fa fa-edit\"></span> Edit</button>";
                                                    echo "      </div>";
                                                    
                                                    echo "      <div class=\"text\">";
                                                    echo "              $activities";
                                                    echo "      </div>";
                                                    echo "  </div>";
                                                    echo "</div>";
                                                    */

                                                    echo "    <div class=\"panel panel-info\">";
                                                    echo "        <div class=\"panel-heading ui-draggable-handle\">";
                                                    echo "            <h3 class=\"panel-title\">$date <span class=\"fa fa-angle-double-right\"></span> $dateofentry</h3>";
                                                    echo "        </div>";
                                                    echo "        <div id=\"$activityid\" class=\"panel-body\">";
                                                    echo "              $activities";
                                                    if ($attachmentPath !== '' && $isImageAttachment) {
                                                        echo "          <div style=\"margin-top:12px;\">";
                                                        echo "              <a href=\"".$attachmentUrl."\" target=\"_blank\" rel=\"noopener\" title=\"Open image\">";
                                                        echo "                  <img src=\"".$attachmentUrl."\" alt=\"Attachment\" style=\"max-width:260px;max-height:180px;border-radius:8px;border:1px solid #d8e2ef;display:block;\"/>";
                                                        echo "              </a>";
                                                        echo "          </div>";
                                                    }
                                                    echo "        </div>";
                                                    echo "        <div class=\"panel-footer\">";
                                                    if ($attachmentPath !== '') {
                                                        echo "            <a class=\"btn btn-info\" target=\"_blank\" rel=\"noopener\" href=\"".$attachmentUrl."\"><span class=\"fa fa-paperclip\"></span> Attachment: ".$attachmentLabel." <span class=\"label label-default\" style=\"margin-left:6px;\">".htmlspecialchars($attachmentTypeLabel, ENT_QUOTES, 'UTF-8')."</span></a> ";
                                                    }
                                                    echo "            <button class=\"btn btn-default\" onclick=\"myfunction('$activityid','$dateofentry','$date')\" id=\"\">Edit</button>";
                                                    echo "        </div>";
                                                    echo "    </div>"; 

                                                    //$j++;
                                                }      
                                                                                                                 
                                            echo "     </div> ";       
                                            echo "  </div>";
                                            //$num = $j;
                                        }        
                                    ?>   
                                         
                                                            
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
        <!-- START PLUGINS -->
        <script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>
        <!-- END PLUGINS -->
        
        <!-- THIS PAGE PLUGINS -->        
        <script type='text/javascript' src='html/js/plugins/icheck/icheck.min.js'></script>
        <script type="text/javascript" src="html/js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>   

        <!-- END PAGE PLUGINS -->
        
        <!-- START TEMPLATE -->
        
        <script type="text/javascript" src="html/js/plugins.js"></script>        
        <script type="text/javascript" src="html/js/actions.js"></script>  
        <script type="text/javascript">
            
            function myfunction(activityid,weeknumber,dateofactivity){    

                var activities = document.getElementById(activityid).innerHTML;
                document.getElementById("tabactivities").style.display = 'none';
                //alert("one");
                $("#contentdiv").load(encodeURI("loadactivity.php?weeknum="+weeknumber+"&activityid="+activityid+"&dateofactivity="+dateofactivity+"&activities="+activities+"&id=<?php echo $id;?>"));

            }
/*
            $(document).ready( function() {
                  $('#customers23').dataTable( {
                    "fnDrawCallback": function( oSettings ) {
                      alert( 'DataTables has redrawn the table' );
                    }
                  } );
            } );




            function updateactivity(){
                var activityid  = $("#activityid").val();

                var newactivity = $(".note-editable").html();//document.getElementById("a"+activityid).innerHTML;
     
                $.get("updateactivity.php?activityid="+activityid+"&newactivity="+newactivity);
            
                alert("Activity updated "+newactivity); 
                //alert(activityid);
                setTimeout(function(){
                    location.reload();}, 800);
            }
*/
     
/*
            function myfunction(weeknum,day,activityid){
                alert("Day is : "+day);
                alert("Week Number is : "+weeknum);
                alert("Activity ID is : "+activityid);
                
                //var currentContent = $("#a"+activityid).html();
                    //$(".note-editable").html(currentContent);

                var newactivity = $(".note-editable").code()[0];//document.getElementById("a"+activityid).innerHTML;
                //var content = $('textarea[name="content"]').html($('#summernote').code());
          
                    //$.get("updateactivity.php?activityid="+activityid+"&newactivity="+newactivity);
                
                    alert("Activity updated is "+newactivity);
            }
            */
        </script>
        
</body>

</html>