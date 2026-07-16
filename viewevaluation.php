<?php require_once 'constants/uni-session-init.php'; ?>
<html>

<head>

<?php include "constants/head.php"; ?>
<link rel="stylesheet" href="css/university-layout-bridge.css?v=20260517b"/>

<script>

    
    //window.onload = myFunction;
</script>


<script>
/*
    function load_js(){
        var head = document.getElementsByTagName('head')[0];
        
        var script4 =  document.createElement('script4');
        script4.type = 'text/javascript';
        script4.src = 'js/plugins.js';
        
        var script5 =  document.createElement('script5');
        script5.type = 'text/javascript';
        script5.src = 'js/actions.js';
        
        var script6 =  document.createElement('script6');
        script6.type = 'text/javascript';
        script6.src = 'js/demo_dashboard.js';
        
        head.appendChild(script4);
        head.appendChild(script5);
        head.appendChild(script6);
    }
    load_js();
    */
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
        <?php include('constants/universitybreadscrumb.php');?>
    <!-- END BREADCRUMB -->   
                
                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <strong>Guide:</strong> Field Evaluation Assessment is completed by the <strong>Field Supervisor</strong>. Select a student to review it, then open <strong>Enter Report Marks</strong> to add University Supervisor report scores.
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title">                              
                                    Student Names</h3>                  
                                </div>
                                <div class="panel-body list-group list-group-contacts">

                                    <?php
                                        include('dbconfig.php');

                                        $sql = "SELECT `student_id`, `fname`, `lname`, `univ_supervisor_id` FROM `student` WHERE univ_supervisor_id = '".$id."';";
                                        $result = mysqli_query($conn,$sql);
                                        $hasStudents = false;

                                        while($row = mysqli_fetch_array($result)){
                                            $hasStudents = true;
                                            $name = $row['fname']." ".$row['lname'];
                                            $reg = $row['student_id'];

                                            echo    "<a class=\"list-group-item overme\" studentlinkid=\"".$reg."\" onclick=\"myFunction('".$name."','".$reg."')\" href=\"#\">";
                                            echo    "   <div class=\"list-group-status status-offline\"></div>";
                                            echo    "   <span class=\"contacts-title\">".$name."</span>";
                                            echo    "   <p>".$reg."</p>     ";                             
                                            echo    "</a>";
                                        }
                                        if(!$hasStudents){
                                            echo "<div class=\"alert alert-warning\">No students are currently assigned to you. Contact admin for allocation.</div>";
                                        }
                                    ?>
                                    
                                </div>                            
                            </div>      
                        </div>
                        <div class="col-md-10">
                            
                            <!-- START DATATABLE EXPORT -->
                            <div class="panel panel-default" style="background-color: rgba(255,255,255,0.5);">
                                <div class="panel-heading"> 
                                    <h3 class="panel-title" id="studentname"></h3>
                                    <div class="pull-right">                                        
                                        <div class="col-md-6">                                        
                                            
                                            <a href="#" data-toggle="dropdown" class="btn btn-info dropdown-toggle">Click to Choose Student <span class="caret"></span></a>
                                            <ul class="dropdown-menu pull-right" role="menu">
                                                <li role="presentation" class="dropdown-header">Student Names</li>
                                                                                               
                                            
                                            <!--<select class="form-control select" id="namesection" onchange="myFunction()">-->
                                                
                                                <?php
                                                    include('dbconfig.php');
                                                    $sql = "SELECT * FROM student WHERE univ_supervisor_id = '".$id."'";
                                                    $result = mysqli_query($conn, $sql);
                                                    
                                                    $name ="";
                                                    $student_id ="";
                                                    $num = 0; 
                                                    
                                                    while($row = mysqli_fetch_array($result)){
                                                        $num++;
                                                        $idzz = $num."";
                                                        $name = "".$row['fname']." ".$row['lname'];
                                                        $student_id = $row['student_id'];
                                                        //echo "<option value=\"".$name."\">".$name."</option>";
                                                        echo "<li><a class=\"overme\" studentlinkid=\"".$student_id."\" onclick=\"myFunction('".$name."','".$student_id."')\" href=\"#\">".$name."</a></li>";
                                                    }
                                                ?>
                                                </ul>
                                            <!--</select>-->
                                        </div>
                                        
                                    </div>                                   
                                    
                                </div>
                                <div class="panel-body" id="logbookdiv"> 
                                    <div class="col-md-12" id="instructions">
                                        <div class="widget widget-default">
                                            <div class="widget-int"><span class="glyphicon glyphicon-circle-arrow-left"></span>
                                                <lable class="widget-subtitle" style="padding-top: 15px; font-size: 22px;"> 
                                                    Select a Student on the Left to View More
                                                </label>
                                            </div>
                                        </div>
                                    </div>   
                                </div>
                    </div>

                </div>         
                <!-- END PAGE CONTENT WRAPPER -->


</div>

<?php //include "constants/page-scripts.php"; ?>

        
     <!--   <script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>-->
        <script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>
        
        
        <!-- START THIS PAGE PLUGINS-->        
        <script type='text/javascript' src='html/js/plugins/icheck/icheck.min.js'></script>        
        <script type="text/javascript" src="html/js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/scrolltotop/scrolltopcontrol.js"></script>
        
        <script type="text/javascript" src="html/js/plugins/morris/raphael-min.js"></script>
        <script type="text/javascript" src="html/js/plugins/morris/morris.min.js"></script>       
        <script type="text/javascript" src="html/js/plugins/rickshaw/d3.v3.js"></script>
        <script type="text/javascript" src="html/js/plugins/rickshaw/rickshaw.min.js"></script>
        <script type='text/javascript' src='html/js/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js'></script>
        <script type='text/javascript' src='html/js/plugins/jvectormap/jquery-jvectormap-world-mill-en.js'></script>                
        <script type='text/javascript' src='html/js/plugins/bootstrap/bootstrap-datepicker.js'></script>                
        <script type="text/javascript" src="html/js/plugins/owl/owl.carousel.min.js"></script>                 
        
        <script type="text/javascript" src="html/js/plugins/moment.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/daterangepicker/daterangepicker.js"></script>
        <!-- END THIS PAGE PLUGINS-->        
        
        
        <script type="text/javascript" src="html/js/plugins/datatables/jquery.dataTables.min.js"></script>
        
        
        <!-- START THIS PAGE PLUGINS--> 

        <script type="text/javascript">
            function myFunction(name, reg){  
                if(name.length > 0){
                    document.getElementById("studentname").innerHTML = ""+name+" - "+reg;
                }

                if(document.getElementById('instructions').style.display === "block"){
                    document.getElementById('instructions').style.display = "none";
                }
            }

            $(document).ready(function(){
                $(".overme").click(function(e){
                    var x = $(this).attr("studentlinkid");
                    $("#logbookdiv").load('loadstudentmarksuniversityview.php?id='+x);
                });
            });
        </script>       

</body>


</html>
