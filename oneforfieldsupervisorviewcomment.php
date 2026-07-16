<?php
include "inactivity.php";
if(!isset($_SESSION['id'])){
	header("Location:index.php");
	exit;
}

$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$regno = isset($_GET['regno']) ? trim($_GET['regno']) : '';

$_SESSION["id"] = $id;
$_SESSION["regno"] = $regno;

if($id === '' || $regno === ''){
	header("Location:index.php");
	exit;
}
?>
<!DOCTYPE html>
<html>
<head>
	<title><script type="text/javascript">alert("silly");</script></title>
	<script type="text/javascript">
		function myotherfunction(week){		
        	document.getElementById('weeknum').value = week;
        	document.getElementById('WeekNumber').innerHTML = "<b><span>"+week+"</span></b> is Selected";
        	document.getElementById('saveButton').disabled = false;
        	//alert("one");
		}
	</script>
</head>
<body>

	<?php
		include('dbconfig.php');

	?>



	<!-- START VERTICAL TABS WITH HEADING -->
    <div class="content-frame" style=\"width:100%;\">                   
	    <!-- START CHECKBOXES RADIO AND SELECT -->
	        <div class="block">
	            <form class="form-horizontal">	                
	                <input type="text" name="WeekNumberInput" id="WeekNumberInput" hidden=""></input>
	                <div class="form-group">
	                	<h5 class="push-up-20 col-md-3" id="WeekNumber">Select A Week </h5>
	                    <label class="control-label"></label>
	                    <div class="col-md-9">
	                    	<a data-toggle="dropdown" class="btn btn-primary dropdown-toggle col-md-3" id="WeekNumber"> Click to Select a Week 
			                	<span class="caret"></span>
			                </a> 
			                <ul class="dropdown-menu animated zooomIn" role="menu">
			                	<?php	
			                		include("dbconfig.php");

			                		$weeks = array('Week 1','Week 2','Week 3','Week 4','Week 5','Week 6','Week 7','Week 8','Week 9','Week 10','Week 11','Week 12'); 


			                		$sql = " SELECT * FROM (
			                    						SELECT `weeknumber`,count(*) AS num 
			                    						FROM `logbookcoments` WHERE `studentid` = '".$regno."'  
			                    						GROUP BY `weeknumber`
			                    						ORDER BY `weeknumber`

			                						) x 
			                						WHERE  x.num > 5 ";

			                		$result = mysqli_query($conn, $sql);
			                		echo mysqli_error($conn);

			                		while($row = mysqli_fetch_array($result) ){
										$week = $row['weeknumber'];
										if(in_array($week, $weeks )){
											$weeks  = array_diff($weeks, array($week));
											//echo "<option>$week</option>";
										}
			                		}	
			                		for($i = 0 ; $i<count($weeks); $i++){
			                			if(isset($weeks[$i])){
			                				//echo "<option onClick=\"\">".$weeks[$i]."</option>";
			                				echo "<li><a class=\"overmme\" studentlinkid=\"".$id."\" onclick=\"myotherfunction('".$weeks[$i]."')\">".$weeks[$i]."</a></li>";
			                			}
			                		}	
								?>    
			                </ul>
			                <div class="col-md-3">                                                                                
		                        <input type="text" class="form-control" id="weeknum" disabled="">
		                    </div>
			                <div class="col-md-3">                                                                                
		                        <input type="text" class="form-control" id="stdregno" value="<?php echo $regno;?>">
		                    </div>
			                <div class="col-md-3">                                                                                
		                        <input type="text" class="form-control" id="fieldid" value="<?php echo $id;?>">
		                    </div>  
	                    </div>
	                </div>  
	                <h5 class="push-up-20">Week's Comment</h5>           
	                <div class="form-group">
	                    <label class="col-md-3 control-label"></label>
	                    <div class="col-md-9">                                                                                
	                        <textarea class="form-control summernote" id="commenttext" rows="7" placeholder="Type Your Comment Here" required=""></textarea>
	                    </div>
	                </div>                              
	                <div class="form-group">
	                    <label class="col-md-3 control-label"></label>
	                    <div class="col-md-9">                                                                                
	                        <a class="btn btn-primary btn-rounded col-md-3" id="saveButton" onclick="saveComment()">
	                        	<span class="glyphicon glyphicon-floppy-saved"></span> Save Comment
	                        </a>
	                    </div>
	                </div>
		        </form>  
		    </div>     
	    <!-- END OF CHECKBOXES RADIO AND SELECT -->   
    </div>                        
    <!-- END VERTICAL TABS WITH HEADING -->
     
        <!-- end info -->
        <!-- end info -->

        <!-- START PRELOADS -->
        <audio id="audio-alert" src="" preload="auto"></audio>
        <audio id="audio-fail" src="" preload="auto"></audio>
        <!-- END PRELOADS -->                         
        
    <!-- START SCRIPTS -->
        <!-- START PLUGINS -->        
        <!-- END PLUGINS -->
        
        <!-- THIS PAGE PLUGINS -->        
        <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>
        <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>        
        
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-datepicker.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-timepicker.min.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-colorpicker.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-file-input.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-select.js"></script>
        <script type="text/javascript" src="js/plugins/tagsinput/jquery.tagsinput.min.js"></script>

     
        <!-- END PAGE PLUGINS -->
        
        <!-- START TEMPLATE -->        
        <script type="text/javascript" src="js/plugins.js"></script>        
        <script type="text/javascript" src="js/actions.js"></script>

        <script type='text/javascript' src='js/plugins/noty/jquery.noty.js'></script>
        <script type='text/javascript' src='js/plugins/noty/layouts/topCenter.js'></script>
        <script type='text/javascript' src='js/plugins/noty/layouts/topLeft.js'></script>
        <script type='text/javascript' src='js/plugins/noty/layouts/topRight.js'></script>            
        <script type='text/javascript' src='js/plugins/noty/layouts/bottomRight.js'></script>            
        <script type='text/javascript' src='js/plugins/noty/layouts/bottomCenter.js'></script>            
        
        <script type='text/javascript' src='js/plugins/noty/themes/default.js'></script>
  
        <script type="text/javascript">
        	var clean;

        	function cleanText(text){
        		clean = text.replace(/[^\w\s\@\.\,\;\/\*\}\{\=\+\_\)\(\&\^\%\$\#\!]/gi, '');
        		return clean;
        	}

        	function saveCommentToDB(){
        		var weeknum = document.getElementById('weeknum').value;
        		var commenttext = document.getElementById('commenttext').value;
        		
        		//cleaned text without apostrophe
        		var desiredCommentText = commenttext.replace(/[^\w\s\@\.\,\;\/\*\}\{\=\+\_\)\(\&\^\%\$\#\!]/gi, '');

        		var regno = document.getElementById('stdregno').value;
        		var fieldid = document.getElementById('fieldid').value;
               // alert(weeknum);
                alert(desiredCommentText);
                //alert(regno);
               // alert(fieldid);
                //,
                //$.get("savesale.php?drugs="+drugs+"&quantities="+quantities ,function (data, status){
                $.get("savecomment.php?weeknumber="+weeknum+"&comment="+desiredCommentText+"&regnumber="+regno+"&fieldsupervisorid="+fieldid, function (weeknum, desiredCommentText, regno, fieldid){
                });
        	}


        	function saveComment(){
        		saveCommentToDB();

                noty({
                    text: 'Purchase Successfuly Saved',
                    layout: 'bottomRight', 
                    type: 'information'                     
                })
                setTimeout(function(){  
                    $.noty.closeAll();
                }, 2000); 
                

            /*
        		var weeknum = document.getElementById('weeknum').value;
        		var commenttext = document.getElementById('commenttext').value;
        		var regno = document.getElementById('stdregno').value;
        		var fieldid = document.getElementById('fieldid').value;

        		$.get("savecomment.php?amount="+amount+"&quantities="+quantities+"&drugid="+drugid+"&profit="+profit, function (amount, quantities, drugid, profit){
                });
			*/
        	}
        </script>
</body>
</html>