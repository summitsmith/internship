<!DOCTYPE html>
<html lang="en">
   <head>        
      <title>Field Supervisors</title>            
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />

      <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
      <!-- END META SECTION -->

      <!-- CSS INCLUDE -->        
      <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
      <!-- EOF CSS INCLUDE -->  
      <script type="text/javascript">
      	function myfunction(){
      		//alert('hello');
      		$("#trigger_id").leanModal({ top : 200, overlay : 0.4, closeButton: ".modal_close" });
      	}
      	window.load = myfunction;
      </script>
	
   </head>
   <body>
   		<div style="background-color: #ff88ff" class="lean_overlay">
   			<button id="trigger_id" onclick="myfunction()" class="btn btn-info btn-rounded">Testing</button>
   		</div>
   </body>	
   <!-- START SCRIPTS -->
   <!-- START PLUGINS -->
   <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
   <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
   <script type="text/javascript" src="js/jquery.leanModal.min.js"></script>
        
   <!-- END TEMPLATE -->
   <!-- END SCRIPTS -->      
</html>
