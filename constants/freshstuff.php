   <!--  <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>        
        <!-- END PLUGINS -->                

        <!-- THIS PAGE PLUGINS -->
        <script type='text/javascript' src="js/plugins/icheck/icheck.min.js"></script>
        <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
        
        <!--<script type="text/javascript" src="js/plugins/datatables/jquery.dataTables.min.js"></script>-->    
        <!-- END PAGE PLUGINS -->

        <!--<script type="text/javascript" src="js/plugins/datatables/jquery.dataTables.min.js"></script>-->
        <script type="text/javascript" src="js/plugins/tableexport/tableExport.js"></script>
        <script type="text/javascript" src="js/plugins/tableexport/jquery.base64.js"></script>
        <script type="text/javascript" src="js/plugins/tableexport/html2canvas.js"></script>
        <script type="text/javascript" src="js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
        <script type="text/javascript" src="js/plugins/tableexport/jspdf/jspdf.js"></script>
        <script type="text/javascript" src="js/plugins/tableexport/jspdf/libs/base64.js"></script>    

        <script type="text/javascript" src="js/plugins/summernote/summernote.js"></script>
        <!-- START TEMPLATE -->
        
        <script type="text/javascript" src="js/plugins.js"></script>        
        <script type="text/javascript" src="js/actions.js"></script>        
        <!-- END TEMPLATE -->
    <!-- END SCRIPTS    

        <script type="text/javascript">
            function updateactivity(){
                var activityid  = $("#activityid").val();
                var newactivity = $( ".note-editable").html();//document.getElementById("a"+activityid).innerHTML;
      
                $.get("updateactivity.php?activityid="+activityid+"&newactivity="+newactivity);
            
                alert("Activity updated");
                setTimeout(function(){
                    location.reload();}, 2500);
            }

            function loadCurrent(activityid,weeknumber,dateofactivity){ 
                alert("three");
                var currentContent = $("#"+activityid).html();
                $(".note-editable").html(currentContent);
                $("#weeknum").html(weeknumber);
                $("#daynum").html(dateofactivity);
                $("#activityid").val(activityid);
            }
        </script>--> 


