<?php 
    include "inactivity.php";
    if(!isset($_SESSION['id'])){
        header("Location:index.php");
        exit;
    }
    $sessionId = trim((string)$_SESSION['id']);
    if($sessionId === ''){
        header("Location:index.php");
        exit;
    }
    $id = $sessionId;
    $_SESSION["id"] = $sessionId;
    if($id === ''){
        header("Location:index.php");
        exit;
    }

//uploadedFile
    if (isset($_POST['TrySubmit'])){
        include('dbconfig.php'); //establish connection to db
            
        $date = $_POST['date'];
        $activity = $_POST['activity'];         
        $weeknumber = $_POST['weeknumber'];
        $id = $sessionId;
        $fileName = $_FILES['uploadedFile']['name'];
        $fileExtension = strtolower(end(explode('.', $fileName)));
        $allowedExtensions = array('png','jpeg','jpg','pdf');
        $activity = clean($activity);
    if(strlen($date)>0 && strlen($activity)>11 && strlen($weeknumber)>0 && strlen($id)>0){
                if (empty($fileName)) {
                //insert into the users table
                $sql = "INSERT INTO `logbook`(`dateofactivity`, `student_id`, `activities`, `weeknumber`, `dateofentry`) VALUES('$date','$id','$activity','$weeknumber',CURRENT_DATE)";
                
                //insert into the fieldsupervisor table
                $result = mysqli_query($conn, $sql); //runs the sql statement
                echo mysqli_error($conn);
                //reload the sign up page of success page
                    require_once('constants/system-popup-response.php');
                    umuRenderSystemPopupResponse('Hello you have successfully added a newentry. Click ok to Continue', 'viewentry.php?id='.$id, 'Add New Entry', 'Continue', 'success');
                }elseif (!empty($fileName) && in_array($fileExtension, $allowedExtensions)) {       
                $NewFileName = trim($id).".".$fileExtension;
                $TempName = $_FILES['uploadedFile']['tmp_name'];
                $UploadDestination = "/Uploads";
                        
                }   
            }   
            else if(strlen($date)<=0 || strlen($activity)<=11 || strlen($weeknumber)<=0 || strlen($id)<=0){
                //reload the sign up page of success page
                    require_once('constants/system-popup-response.php');
                    umuRenderSystemPopupResponse('Sorry! Blank activities can not be submitted.', 'viewentry.php?id='.$id, 'Add New Entry', 'Back', 'warning');
            }

            function clean($string) {
               $string = str_replace("'", "\'", $string); // Replaces all spaces with hyphens.
               return $string;
            }
    }/*else{
        echo "<script>alert('Nothing has been received!')</script>";
    }*/
?>
<!DOCTYPE html>
<html lang="en">
    <head>        
        <!-- META SECTION -->
        <title>Adding New Activity</title>            
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        
         <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
        <!-- END META SECTION -->
        
        <!-- CSS INCLUDE -->        
        <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
        <link rel="stylesheet" href="css/student-layout-bridge.css?v=20260515a"/>
        <style type="text/css">
            #custom-button{
                padding: 10px;
                color: white;
                background-color: #33414e;
                border:1px solid #000;
                border-radius: 5px;
                cursor: pointer;
            }
            #custom-button:hover{
                background-color: #aaa;
            }
            #custom-text{
                margin-left: 10px;
                color: #aaa;
            }
        </style>    
        <!-- EOF CSS INCLUDE -->
        <script type="text/javascript">
        		function updateWeekDays(week){
					var weeknum = week;
                	document.getElementById('weeknumlabel').value = weeknum;
                    document.getElementById('weeknumlabel2').innerHTML = ""+weeknum+"";
                    document.getElementById('daylabel').value = "";
                    document.getElementById('daylabel2').innerHTML = "";
                    document.getElementById('entryStatus').innerHTML = "Week selected. Now choose a day.";
                    $("#dayhere").load(encodeURI("loadweekdays.php?weeknum="+weeknum+"&id=<?php echo $id;?>"), function() {
                        if ($("#dayhere li").length === 0) {
                            document.getElementById('entryStatus').innerHTML = "All days in "+weeknum+" are already used. Please select another week.";
                        }
                    });
                    validatesavebutton();
                }
                function updateWeekDays2(day){
                	document.getElementById('daylabel').value = day;
                	document.getElementById('daylabel2').innerHTML = ""+day;
                    document.getElementById('entryStatus').innerHTML = "Day selected. Enter activity details, then click Save Activity.";
                    validatesavebutton();
                }  

                function validatesavebutton(){
                    var weeknum = document.getElementById('weeknumlabel').value;
                    var day = document.getElementById('daylabel').value;         
                    if(weeknum.length>0 && day.length>0){
                        document.getElementById('testedjust').disabled = false;
                    } else {
                        document.getElementById('testedjust').disabled = true;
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
            <?php include "constants/sidebar-modern.php"; ?>

			</div>

<div class="page-content">	
<?php include "constants/header-modern.php"; ?>
<!-- START BREADCRUMB -->
<?php include('constants/studentbreadscrumb.php');?>
<!-- END BREADCRUMB -->  
<div class="page-content-wrap">                            
<div class="row">
<div class="col-md-12">
<form method="POST" action="addnewentry.php?id=<?php echo $id;?>" enctype="multipart/form-data" id="ActivityForm" class="form-horizontal" role="form"><!--class="form-horizontal" role="form" newentry.php?id=<?php //echo $id;?>-->
<div class="content-frame">                        
<div class="content-frame-top">                        
<div class="page-title">                    
<h2><span class="fa fa-edit"></span> New Activity</h2>
</div>                                                    
<div class="pull-right">                            
<button class="btn btn-info" id="testedjust" disabled="true" type="submit" name="SaveActivity"><span class="fa fa-save"></span> Save Activity</button><!--working();-->
<!--<input type="submit" name="SaveActivity" value="<span class='fa fa-save'></span> Save Activity">-->
</div>                           
</div>
</div>
<div class="block">
<!--<form class="form-horizontal" role="form" action="addnewentry.php?id=<?php //echo $id;?>" method="POST">-->                               	
	<div class="form-group">
	    <h4 id="weeknumlabel2" class="col-md-2 control-label" style="text-align: left; padding-left: 40px;"></h4>
	<div class="col-md-1">  
		<a data-toggle="dropdown" class="btn btn-default dropdown-toggle">Click to Select a Week <span class="caret"></span>
		</a> 
		                                          
		<ul class="dropdown-menu pull-right animated zooomIn xn-drop-left" role="menu">
	   <?php	
		include("dbconfig.php");
        $idSafe = mysqli_real_escape_string($conn, $id);
		$weeks = array('Week 1','Week 2','Week 3','Week 4','Week 5','Week 6','Week 7','Week 8','Week 9','Week 10','Week 11','Week 12'); 

        $sql = " SELECT * FROM (		                                    				SELECT `weeknumber`,count(*) AS num 
                              FROM `logbook` WHERE `student_id` = '".$idSafe."'  
		                      GROUP BY `weeknumber`
		                      ORDER BY `weeknumber`
                              ) x 
		                      WHERE  x.num > 5 ";

		                      $result = mysqli_query($conn, $sql);
                              echo mysqli_error($conn);
                                                        
                              $week = array();
                              $weeksList = array();
                                while($row = mysqli_fetch_array($result) ){
                                                            
                                array_push($week,$row['weeknumber']);
                                                      }

                                $weeksList  = array_diff($weeks, $week);
                                                        //echo "<option>$week</option>";
                                                        
                                if (count($weeksList) > 0) {
                                    foreach($weeksList as $weekItem){
                                        echo "<li><a class=\"overme\" studentlinkid=\"".$weekItem."\" onclick=\"updateWeekDays('".$weekItem."')\" href=\"#\">".$weekItem."</a></li>";
                                    }
                                } else {
                                    echo "<li><a href=\"#\" onclick=\"return false;\">All weeks are fully filled.</a></li>";
                                }
													?>    
		                                        </ul>

	                                        </div>
	                                         
	        <input name="weeknumber" id="weeknumlabel" hidden type="text">
	        <input name="date" id="daylabel" hidden type="text">

	        <h4 id="daylabel2" class="col-md-2 control-label" style="text-align: right; padding-left: 40px;"></h4>
	        <div class="col-md-2">
		        <a data-toggle="dropdown" class="btn btn-default dropdown-toggle">Click to Select Day <span class="caret"></span>
                </a> 
		                                          
		    <ul id="dayhere" class="dropdown-menu pull-right animated zooomIn xn-drop-left" role="menu">
            </ul>
	                                            <!--<input name="date" type="text" class="form-control datepicker" value="" required="">-->
	                                            <!--<select id="dayhere" name="date" class="form-control">
	                                                
	                                            </select>-->
	        </div>	                 
                                            <!--<button class="btn btn-info" type="submit"  style="margin-right: 20px;"  onClick="noty({text: 'Successfully Added', layout: 'topRight', type: 'success'});" >Save Activity</button>-->
	        </div>
            <div class="alert alert-info" id="entryStatus" style="margin-top:10px;">
                Choose a week first, then choose a day to activate the Save Activity button.
            </div>

<p>Type your activity content in the space below <i class="fa fa-level-down"></i>(Attach any relevant files, images) AND click the <strong>Save Activity</strong> button to save your Activity</p>
<textarea name="activity" cols="160" rows="16" required=""></textarea><br>
<b><h4>Attachement: <h5>(Allowed files: .jpg, .jpeg, .png, .bmp, .pdf, .doc, .docx, .xls, .xlsx. Max 10MB)</h5></h4>
<input type="file" name="uploadedFile" id="real-file" size="16"> <!--style="display:none;"-->
<!--<button id="custom-button">BROWSE FOR FILE</button>
<span id="custom-text">You have not selected any file yet.</span>-->
</b>
<!--<input type="submit" name="TrySubmit" class="btn btn-info" id="testedjust" value="Save Activity" onclick="submitData();">-->
</form>
                                            
    </div>
                            
                        </div>                   
                    </div>
                
                </div>
                <!-- END PAGE CONTENT WRAPPER -->                                
            </div>            
            <!-- END PAGE CONTENT -->
        </div>
        <!-- END PAGE CONTAINER -->

        <!-- success -->
        <div class="message-box message-box-success animated fadeIn" id="message-box-success">
            <div class="mb-container">
                <div class="mb-middle">
                    <div class="mb-title"><span class="fa fa-check"></span> Successfuly Added</div>
                    <div class="mb-content">
                        <p>Click Ok to Continue.</p>
                    </div>
                    <div class="mb-footer">
                        <button class="btn btn-default btn-lg pull-right mb-control-close">Ok</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- end success -->

        <!-- START PRELOADS -->
        <audio id="audio-alert" src="audio/alert.mp3" preload="auto"></audio>
        <audio id="audio-fail" src="audio/fail.mp3" preload="auto"></audio>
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
        
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-datepicker.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-timepicker.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-colorpicker.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-file-input.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-select.js"></script>
        <script type="text/javascript" src="html/js/plugins/tagsinput/jquery.tagsinput.min.js"></script>

        <script type="text/javascript" src="html/js/plugins/codemirror/codemirror.js"></script>        
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/htmlmixed/htmlmixed.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/xml/xml.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/javascript/javascript.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/css/css.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/clike/clike.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/php/php.js"></script>    

        <script type="text/javascript" src="html/js/plugins/summernote/summernote.js"></script>
    
        <!-- END PAGE PLUGINS -->
        
        <!-- START TEMPLATE -->
        
        <script type="text/javascript" src="html/js/plugins.js"></script>        
        <script type="text/javascript" src="html/js/actions.js"></script>   

        <script type='text/javascript' src='html/js/plugins/noty/jquery.noty.js'></script>
        <script type='text/javascript' src='html/js/plugins/noty/layouts/topCenter.js'></script>
        <script type='text/javascript' src='html/js/plugins/noty/layouts/topLeft.js'></script>
        <script type='text/javascript' src='html/js/plugins/noty/layouts/topRight.js'></script>            
        <script type='text/javascript' src='html/js/plugins/noty/layouts/bottomRight.js'></script>            
        <script type='text/javascript' src='html/js/plugins/noty/layouts/bottomCenter.js'></script>            
        
        <script type='text/javascript' src='html/js/plugins/noty/themes/default.js'></script>
        <script type="text/javascript">
            $(document).ready(function(){
                $('#ActivityForm').on('submit', function() {
                    document.getElementById('testedjust').disabled = true;
                    document.getElementById('entryStatus').innerHTML = "Saving activity... please wait.";
                });
            });      
                             
        </script>     
        <!-- END TEMPLATE -->
    <!-- END SCRIPTS -->
    </body>
</html>
