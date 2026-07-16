<!DOCTYPE html>
<html>
	<head>
		<title></title>

        <script language="text/javascript">
           function load_js()
           {
              var head= document.getElementsByTagName('head')[0];
              var script= document.createElement('script');
              var script2= document.createElement('script');
              var script3= document.createElement('script');
              script.type= 'text/javascript';
              script2.type= 'text/javascript';
              script3.type= 'text/javascript';
              script.src= 'html/js/plugins/jquery/jquery.min.js?cachebuster='+ new Date().getTime();
              script2.src= 'html/js/plugins/jquery/jquery-ui.min.js?cachebuster='+ new Date().getTime();
              script3.src= 'html/js/plugins/bootstrap/bootstrap.min.js?cachebuster='+ new Date().getTime();
              head.appendChild(script);
              head.appendChild(script2);
              head.appendChild(script3);
           }
           //load_js();
        </script>
	</head>
	<body>
		<?php
      include('inactivity.php');
      if (!isset($_SESSION['id'])) {
        echo "<script>window.location='index.php';</script>";
        exit;
      }

			include('dbconfig.php');
      $id = trim((string)$_SESSION['id']);
      $activityid = isset($_GET['activityid']) ? trim((string)$_GET['activityid']) : '';

      if ($id === '' || $activityid === '') {
        echo "<script>window.location='index.php';</script>";
        exit;
      }

      $idSafe = mysqli_real_escape_string($conn, $id);
      $activitySafe = mysqli_real_escape_string($conn, $activityid);
      $logSql = "SELECT `id`, `weeknumber`, `dateofactivity`, `activities` FROM `logbook` WHERE `id`='".$activitySafe."' AND `student_id`='".$idSafe."' LIMIT 1";
      $logRes = mysqli_query($conn, $logSql);
      if (!$logRes || mysqli_num_rows($logRes) < 1) {
        echo "<script>window.location='viewentry.php?id=".rawurlencode($id)."';</script>";
        exit;
      }

      $entry = mysqli_fetch_assoc($logRes);
      $weeknum = (string)$entry['weeknumber'];
      $day = (string)$entry['dateofactivity'];
      $activities = (string)$entry['activities'];
		?>
		<div class="col-md-12">
            <form class="form-horizontal" role="form" action="updateactivity.php?id=<?php echo $id;?>&activityid=<?php echo $activityid;?>"  method="POST">
        	<div class="content-frame">                        
            	<div class="content-frame-top"> 
                    <div class="page-title">                    
                        <h2><span class="fa fa-edit"></span> Editing Activity for <?php echo $day;?> <span class="fa fa-angle-double-right"></span> <?php echo $weeknum;?></h2>
                    </div>                                                    
                    <div class="pull-right">                            
                        <button class="btn btn-info" id="testedjust" type="submit"><span class="fa fa-save"></span> Update Activity</button>
                    </div>                           
                </div>
            </div>
            <div class="block">
            	
                <p>Re-Type or Edit your activity content in the space below <i class="fa fa-level-down"></i> AND click the <strong>Update Activity</strong> button to save changes</p>
            	<textarea name="newactivity" cols="160" rows="20"><?php echo $activities;?></textarea>       
            </div>
            </form>
        </div>
                        
        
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
        <script type="text/javascript">
            $("#tryingjust").summernote({
                  height: 400,
                  toolbar: [
                        // [groupName, [list of button]]
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['font', ['strikethrough', 'superscript', 'subscript']],
                        ['fontname', ['fontname']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['height', ['height']]
                      ],
                  placeholder: 'type with apple, orange, watermelon and lemon',
                  hint: {
                    words: ['apple', 'orange', 'watermelon', 'lemon'],
                    match: /\b(\w{1,})$/,
                    search: function (keyword, callback) {
                      callback($.grep(this.words, function (item) {
                        return item.indexOf(keyword) === 0;
                      }));
                    }
                  }
                });
                $('#tryingjust').summernote({
                  disableDragAndDrop: true
                });
        </script> 
 
	</body>
</html>

