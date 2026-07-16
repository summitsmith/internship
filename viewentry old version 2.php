<?php 
	
	$id = $_GET['id'];

?>


<html>

<head>

	<?php include "constants/head.php"; ?>

	<script type="text/javascript">

            
	</script>
</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebar.php"; ?>

</div>

<div class="page-content">
		<?php include "constants/topbar.php"; ?>
	<!-- START BREADCRUMB -->
		<?php include('constants/universitybreadscrumb.php');?>
	<!-- END BREADCRUMB -->   
		                
	<!-- PAGE CONTENT WRAPPER -->
	<div class="page-content-wrap"> 
		<div class="row">
			<div class="col-md-12">
				<div class="content-frame col-md-12">
		            <div class="panel-heading" style="">
		                <h5 class="pull-right panel-title" id="headname"></h5>   	                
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
                                    <li><a href="#week1" data-toggle="tab">Week 12</a></li>
                                   
                                </ul>                    
                                <div class="panel-body tab-content" style=\"width:100%;\">

                                        
                                    <?php
                                        $num = 0;
                                        for($i=1; $i<=12; $i++){
                                            if($i ==1){
                                                $state = "active";
                                            }   
                                            else{
                                                $state= "";
                                            }
                                            echo "<div class=\"tab-pane $state\" id=\"week$i\">";
                                            echo "  <div class=\"list-group\">";
                                                                                 
                                                $mystatement = "SELECT * FROM `logbook` WHERE `student_id`='".$id."' 
                                                    AND `weeknumber`= 'Week $i' 
                                                    ORDER BY `dateofactivity`;";

                                                $result = mysqli_query($conn, $mystatement);    
                                                $j = $num;
                                                while($row = mysqli_fetch_array($result)){
                                                    $date = $row['dateofactivity'];
                                                    $dateofentry = $row['weeknumber'];
                                                    $activities = $row['activities'];
                                                    $activityid = $row['id'];
                                                    
                                                    echo "<div class=\"messages messages-img\">";
                                                    echo "  <strong class=\"pull-right\">$date <span class=\"fa fa-angle-double-right\"></span> $dateofentry</strong>"; 
                                                    echo "      <div class=\"item item-visible\">";                                                     
                                                    echo "          <div class=\"image\" style=\"padding-top:15px;\">";
                                                    echo    "<div id=\"$activityid\" style=\"display:none;\">$activities</div>";
                                                    echo "              <button class=\"btn btn-round btn-info btn-xs btn-default pull-right mb-control\" id=\"mb-control$i\" onclick=\"myfunction('$activityid','$dateofentry','$date')\"><span class=\"fa fa-edit\"></span> Edit</button>";
                                                    echo "          </div>";
                                                    
                                                    echo "          <div class=\"text\">";
                                                    echo "              $activities";
                                                    echo "          </div>";
                                                    echo "      </div>";
                                                    echo "</div>";

                                                    //DIALOGS
                                                    
                                                    echo "<div class=\"message-box message-box-info animated fadeIn\" id=\"message-box-info$j\">";
                                                    echo "    <div class=\"mb-container\">";
                                                    echo "        <div class=\"mb-middle\">";
                                                    echo "            <div class=\"mb-title\"><span class=\"fa fa-edit\"></span> $date - $dateofentry</div>";
                                                    echo "            <div class=\"mb-content\">";
                                                    echo "                     <div  id=\"a". $activityid."\" class=\"form-control summernote\" rows=\"5\"> $activities </div>";  
                                                    echo "            </div>";
                                                    echo "            <div class=\"mb-footer\">";
                                                    //echo "                <input id=\"activityid\" type=\"text\" hidden=\"\"></input>";
                                                    echo "                <button onclick=\"updateactivity()\" class=\"btn btn-primary btn-rounded pull-right mb-control-close\"><span class=\"fa fa-save\"></span>Update</button>";
                                                    echo "                <button style=\"margin-right:10px; color:#fff;\" class=\"btn btn-danger btn-rounded pull-right mb-control-close\"><i class=\"fa fa-times\"></i>Close</button>";
                                                    echo "            </div>";
                                                    echo "        </div>";
                                                    echo "    </div>";
                                                    echo "</div>";
                                                    
                                                    $j++;
                                                }      
                                                                                                                 
                                            echo "     </div> ";       
                                            echo "  </div>";
                                            $num = $j;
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
        <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>
        <!-- END PLUGINS -->
        
        <!-- THIS PAGE PLUGINS -->        
        <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>
        <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>   

        <!-- END PAGE PLUGINS -->
        
        <!-- START TEMPLATE -->
        
        <script type="text/javascript" src="js/plugins.js"></script>        
        <script type="text/javascript" src="js/actions.js"></script>  
        <script type="text/javascript">
            
            function myfunction(activityid,weeknumber,dateofactivity){       
                var activities = document.getElementById(activityid).innerHTML;
                document.getElementById("tabactivities").style.display = 'none';
                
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