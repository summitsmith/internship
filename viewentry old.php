<html>


<head>
<?php include "inactivity.php"?>
<?php include "constants/head.php"; ?>
<?php
	$id = $_GET['id'];
	
	$_SESSION["id"] = $id;
?>
 <script type="text/javascript" src="ajax.js"></script>  
</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebar.php"; ?>

</div>

<div class="page-content">
    <?php include "constants/topbar.php"; ?>
    <!-- START BREADCRUMB -->
    <?php include('constants/studentbreadscrumb.php');?>
    <!-- END BREADCRUMB --> 

                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">
                
                    <div class="row">
                        <div class="col-md-12">
                            
                            <!-- START DATATABLE EXPORT -->
                            <div class="panel panel-default">
                                <div class="panel-heading"> 
                                    <h3 class="panel-title">My Logbook</h3>
                                    <div class="btn-group" style="float:center; text-align:center;padding-left:500px" onclick="location.href='newentry.php?id=<?php echo $id?>';">
                                        <button class="btn btn-info btn-block"><i class="fa fa-plus"></i> Enter New Activity</button>


									</div>
                                    <div class="btn-group pull-right">
                                        <button class="btn btn-danger dropdown-toggle" data-toggle="dropdown"><i class="fa fa-bars"></i> Export Data</button>
                                        <ul class="dropdown-menu">
                                         <li class="divider"></li>
                                  
                                            <li><a href="#" onClick ="$('#customers2').tableExport({type:'doc',escape:'false'});"><img src='img/icons/word.png' width="24"/> Word</a></li>
                                            
                                            <li class="divider"></li>
                                         
                                            <li><a href="#" onClick ="$('#customers2').tableExport({type:'pdf',escape:'false'});"><img src='img/icons/pdf.png' width="24"/> PDF</a></li>
                                        </ul>
                                    </div>                                    
                                    
                                </div>
                                <div class="panel-body" style="background-color: rgba(0, 255, 196, 0.1);">    
                                    <div class="tasks ui-sortable">                               
                                        <table id="customers23" class="table datatable">
                                            <thead style="opacity: 1; height: 0px;">
                                                <tr role="row">
                                                    <th class="sorting_disabled"></th>
                                                    <th class="sorting_disabled"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- START PORTLET -->   
                                                <?php
                                                    include('dbconfig.php');
                                                    
                                                   
                                                    $sql = "SELECT `id`, `dateofactivity`, `student_id`, `activities`, `weeknumber`, `dateofentry` FROM `logbook` WHERE `student_id` = '".$id."' ORDER BY `dateofactivity` asc;";
                                                    $result = mysqli_query($conn, $sql);
                                                    $length = mysqli_num_rows($result);
                                                    while($row = mysqli_fetch_array($result)){
                                                        $dateofactivity = $row['dateofactivity'];
                                                        $weeknumber = $row['weeknumber'];
                                                        $activity   = $row['activities'];
                                                        $activityid = $row['id'];

                                                        echo "<tr role=\"row\" class=\"odd\">";
                                                        /*
                                                        echo    "   <div class=\"row scRow\">";
                                                        echo    "       <div class=\"col-md-12 scCol\">";

                                                        echo    "           <div class=\"panel panel-info\" id=\"grid_block_5\">";
                                                        echo    "               <div class=\"panel-heading\"> ";                                 
                                                        echo    "                   <h3 class=\"panel-title\">".$weeknumber."</h3>";
                                                        echo    "                   <h5 class=\"panel-title pull-right\"><span>Comment Made on: </span>".$date."</h5>";
                                                        echo    "               </div>";
                                                        echo    "               <div class=\"panel-body\">";
                                                        echo    "                   ".$comment."";
                                                        echo    "               </div>";
                                                        echo    "           </div>";               

                                                        echo    "       </div>";
                                                        echo    "   </div>";*/
                                                        echo "  <td>";
                                                        echo "      <div class=\"panel-body panel-body-image\" style=\"padding: 40px 10px 0px 0px;\">";
                                                        echo "          <a href=\"#\" class=\"panel-body-inform\">";
                                                       // echo "              <span class=\"glyphicon glyphicon-saved\"></span>";
                                                        echo "              <span class=\"fa fa-check-circle\" style=\"padding:4px 5px 0px 0px;\"></span>";
                                                        echo "          </a>";             
                                                        echo "      </div>";        
                                                        echo "  </td>";
                                                        echo "  <td>";
                                                        echo    "   <div class=\"task-item task-info\">";                                    
                                                        echo    "       <div class=\"task-text ui-sortable-handle\">$activity</div>";
                                                        echo    "       <div class=\"task-footer\">";
                                                        echo    "           <div class=\"pull-left\"><span class=\"fa fa-clock-o \"></span> $dateofactivity <strong> of </strong> $weeknumber </div>";                                                    
                                                        echo    "           <div class=\"pull-right\">";
                                                        echo    "<div id=\"$activityid\" style=\"display:none;\">$activity</div>";
                                                        echo    "               <button type=\"button\" class=\"btn btn-default mb-control\" onclick=\"loadCurrent('$activityid','$weeknumber','$dateofactivity')\" data-box=\"#updateactivity\"> <span class=\"fa fa-edit\"></span>Edit</button>";
                                                        echo    "           </div>";
                                                        echo    "       </div>";                                    
                                                        echo    "   </div>";

                                                       

                                                        echo "  </td>";

                                                        echo "</tr>";

                                                        

                                                    }
                                                    
                                                ?>
                                                <!-- END PORTLET -->
                                                
                                            </tbody>
                                        </table>

                                        <?php
                                            $sql = "SELECT `id`, `dateofactivity`, `student_id`, `activities`, `weeknumber`, `dateofentry` FROM `logbook` WHERE `student_id` = '".$id."' ORDER BY `dateofactivity` asc;";
                                                    
                                            $result = mysqli_query($conn, $sql);
                                            $length = mysqli_num_rows($result);

                       

                                            echo "    <div class=\"message-box message-box-info animated fadeIn\" id=\"updateactivity\">";
                                            echo "        <div class=\"mb-container\">";
                                            echo "            <div class=\"mb-middle\">";
                                            echo "                <div class=\"mb-title\"><span class=\"fa fa-globe\"></span><span id=\"daynum\"> $dateofactivity</span> <strong id=\"weeknum\">$weeknumber</strong></div>";
                                            echo "                <div class=\"mb-content\">";
                                            echo "                     <div  id=\"a". $activityid."\" class=\"form-control summernote\" rows=\"5\"> $activity </div>";                    
                                            echo "                </div>";
                                            echo "               <div class=\"mb-footer\">";
                                            echo "                      <input id=\"activityid\" type=\"text\" hidden=\"\"></input>";
                                            echo "                    <button onclick=\"updateactivity()\" class=\"btn btn-default btn-lg pull-right mb-control-close\">Update</button>";  
                                            echo "                    <button class=\"btn btn-default btn-lg pull-right mb-control-close\">Cancel</button>";
                                            echo "                </div>";
                                            echo "            </div>";
                                            echo "        </div>";
                                            echo "    </div>";
                                            


                                            
                                        ?>
                                    </div>                                 
                                    
                                </div>
                            </div>
                            <!-- END DATATABLE EXPORT -->                            
                            

                        </div>
                    </div>

                </div>         
                <!-- END PAGE CONTENT WRAPPER -->


</div> 
        <!-- START PRELOADS -->
        <audio id="audio-alert" src="audio/alert.mp3" preload="auto"></audio>
        <audio id="audio-fail" src="audio/fail.mp3" preload="auto"></audio>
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
        
        <script type="text/javascript" src="js/plugins/datatables/jquery.dataTables.min.js"></script>    
        <!-- END PAGE PLUGINS -->

        <!-- START TEMPLATE -->
        
        <script type="text/javascript" src="js/plugins.js"></script>        
        <script type="text/javascript" src="js/actions.js"></script>        
        <!-- END TEMPLATE -->
    <!-- END SCRIPTS -->    

        <!--<script type="text/javascript" src="js/plugins/datatables/jquery.dataTables.min.js"></script>-->
        <script type="text/javascript" src="js/plugins/tableexport/tableExport.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jquery.base64.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/html2canvas.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jspdf/jspdf.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jspdf/libs/base64.js"></script>    


        <script type="text/javascript" src="js/plugins/summernote/summernote.js"></script>


        <script type="text/javascript">                                            
      
/*
			$(document).ready( function() {
				  $('#customers23').dataTable( {
				    "fnDrawCallback": function( oSettings ) {
				      alert( 'DataTables has redrawn the table' );
				    }
				  } );
			} );
*/

			var counting = 0;
			var pages = ["page1"];
            $(document).ready(function() {
                var table = $('#customers23').DataTable()                     	

                 /*
                $('#customers2 tbody').on('click', 'tr', function () {
                    alert("ZXcz");
                        $("#newstuff").load("constants/freshstuff.php");
                } );
				*/
				table.destroy();

					$('#customers23').dataTable({
			   		"fnDrawCallback": function(oSettings) {
			      		//alert( 'DataTables has redrawn the table'+ counting );
			      		var table2 = $('#customers23').DataTable();
                        var info2 = table2.page.info();

                        var pagenum = info2.page+1;
                        alert(pagenum);

			      		if(!hasIt("page"+pagenum)){

			       			$("#newstuff").load("constants/freshstuff.php");

			       			pages.push("page"+pagenum);
                            //alert("testing two");
			       		}
			       		else{
                            alert("testing one");
			       		}
			       		counting++;
			   		}
				});
            } );	


            function updateactivity(){
                var activityid  = $("#activityid").val();
            	var newactivity = $( ".note-editable").html();//document.getElementById("a"+activityid).innerHTML;
      
            	$.get("updateactivity.php?activityid="+activityid+"&newactivity="+newactivity);
            
                alert("Activity updated");
                setTimeout(function(){
                    location.reload();}, 2500);
            }

            function hasIt(page){
            	for(i=0; i<pages.length; i++){
            		if(pages[i] == page){
            			return true;
            		}
            	}

            	return false;
            }
            function loadCurrent(activityid,weeknumber,dateofactivity){               
                var currentContent = $("#"+activityid).html();
                $(".note-editable").html(currentContent);
                $("#weeknum").html(weeknumber);
                $("#daynum").html(dateofactivity);
                $("#activityid").val(activityid);
            }
        </script>
            <!-- END PAGE PLUGINS -->

</body>


</html>