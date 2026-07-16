
<!DOCTYPE html>
<html>
<head>
	<title>Student Logbook Activities</title>
</head>
<body>

	<?php
		include('dbconfig.php');
		$id = $_GET['regno'];

	?>

	<div class="col-md-8" id="instructions" style="display: none;">
        <div class="widget widget-default">
            <div class="widget-int"><span class="glyphicon glyphicon-circle-arrow-left"></span>
            	<lable class="widget-subtitle" style="padding-top: 15px; font-size: 22px;"> Select a Student on the Left to View More</label>
            </div>
        </div>
    </div>

	<!-- START VERTICAL TABS WITH HEADING -->
    <div class="content-frame" style=\"width:100%;\">                   
        
        <div class="tabs" style=\"width:100%;\">
            <ul class="nav nav-tabs nav-justified">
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
	            	for($i=1; $i<=12; $i++){
						if($i ==1){
	            			$state = "active";
	            		}	
	            		else{
	            			$state= "";
		                }
		                echo "<div class=\"tab-pane $state\" id=\"week$i\">";
					    echo "                            <h5 class=\"pull-left\">Week $i Activities</h5>   "; 
					                                    
					     echo "                               <button type=\"button\" class=\"pull-right btn btn-info btn-sm mb-control\" data-box=\"#dweek$i\">View Comment</button>";
					    echo "                        <div class=\"list-group\">";
					                            	         
						                            	     	$mystatement = "SELECT * FROM `logbook` WHERE `student_id`='".$id."' 
						                            	     		AND `weeknumber`= 'Week $i'	
						                            	     		ORDER BY `dateofactivity`;";

																$result = mysqli_query($conn, $mystatement);	
		        												
		        												while($row = mysqli_fetch_array($result)){
		        													$date = $row['dateofactivity'];
		        													$dateofentry = $row['dateofentry'];
		        													$activities = $row['activities'];

		 															echo "<a class=\"list-group-item col-md-12\" href=\"#\">";
									                                echo "     <strong class=\"text-muted\">Field Activity for: $date</strong>";
									                                echo "     <strong class=\"pull-right text-muted\">Entered on : $dateofentry</strong>";
									                                echo "    <p> $activities </p>";
									                                
									                                echo "</a>";   
		        												}	   
					                                                                         
					    echo "                         </div> ";       
		                echo "  </div>";

		                //DIALOGS
		                	$mystatement2 = "SELECT * FROM `logbookcoments` WHERE `studentid`='".$id."' 
	    	     		AND `weeknumber`= 'Week $i'";

						$result2 = mysqli_query($conn, $mystatement2);	
						$comment = "<label class=\"label label-danger\" style=\"font-size: 20px;\"><span class=\"glyphicon glyphicon-warning-sign\"></span> No comment Available for Week $i</label>";
				     	if(mysqli_num_rows($result2)>0){
					     	while($row = mysqli_fetch_array($result2)){
								$comment = "<p style=\"font-size: 16px;\"><span class=\"glyphicon glyphicon-log-in\"></span> " .$row['weekcomment']. "</p>";	
							}  
						}


						echo "<div class=\"message-box message-box-info animated fadeIn\" id=\"dweek$i\">";
		    	        echo " 	<div class=\"mb-container\">";
		                echo "		<div class=\"mb-middle\">";
		                echo "    		<div class=\"mb-title\"><span class=\"fa fa-check\"></span> Field Supervisor - Week $i Comment</div>";
		                echo "   		<div class=\"mb-content\">";
		                echo "      	  	$comment";
		                echo "    		</div>";
		                echo " 			<div class=\"mb-footer\">";
		                echo "        		<button class=\"btn btn-default btn-lg pull-right mb-control-close\">Close</button>";
		                echo "	    	</div>";
		                echo "		</div>";
		            	echo "	</div>";
		            	echo "</div>";

			        }        
				?>   
	                                      
            </div>
        </div>
    </div>                        
    <!-- END VERTICAL TABS WITH HEADING -->

    <!-- info -->
 
      						<!-- info -->
     
        <!-- end info -->
        <!-- end info -->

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

</body>
</html>
