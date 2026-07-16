<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">
<head>
  <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <?php 
        include('dbconfig.php');

        $userids = array();

        $sql = "SELECT `user_id` FROM `user`";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_array($result)) {
            $userids[] = $row;
        }
    ?>
	<meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
	<title>Uganda Martyrs University</title>
	
	<link rel="stylesheet" type="text/css" href="css/style.css" media="all" />
	
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.6/jquery-ui.min.js"></script>
    <script type="text/javascript" src="js/jquery.inputfocus-0.9.min.js"></script>
    <script type="text/javascript" src="js/jquery.main.js"></script>
    <script type="text/javascript">
        function checkreg(){
            
            var useridJSON = <?php echo json_encode($userids);?>;
            var useridArray = JSON.parse(JSON.stringify(useridJSON));

            $('#registrationnumber').bind('input', function() { 
                    for(i=0; i<useridArray.length; i++){
                        if ($(this).val() == useridArray[i].user_id) {                        
                            document.getElementById('lastname').value = "";
                            document.getElementById('firstname').value = "";
                            document.getElementById('registrationnumber').value = "";
                            alert(useridArray[i].user_id+" Already exists. Please login using your Username and Password");
                        }
                        else if($(this).val() != useridArray[i].user_id){
                            //document.getElementById('lastname').disabled = false;
                        }
                       //alert($(this).val()); // get the current value of the input field. 
                       // get the current value of the input field. 
                   } 
                });

           // $('#username').keyup(function(e) {
            //   alert("one"); 


               // $oldpass = $(this).val();
              //  var myarray = <?php// echo $userids;?>
                //testloop();

                    /*
                    alert($oldpass);
                    
                    if($oldpass == <?php //echo $oldpassword?>){
                        enableOthers();
                    }
                    else disableOthers();*/
            //});
            //alert('hehehe');
        }
        

        window.onload = function() {
                document.getElementById("username").focus();
                    //checkreg();
            };
    </script>
</head>
<body>
	
	<div id="container">
        <form action="#" role="form" method="post" id="studentsignup">
	
            <!-- #first_step -->
            <div id="first_step">
                
                
                <div class="form">
                    
                    <input type="text" name="username" id="username" onchange="checkreg()" />
                    <label for="username"><strong style="color: #000;">USERNAME</strong><small> (At least 4 characters - Uppercase letters, lowercase letters and numbers only)</small></label>
                    
                    <input type="password" name="password" id="password"/>
                    <label for="password"><strong style="color: #000;">PASSWORD</strong> <small>(At least 4 characters. Use a mix of upper and lowercase for a strong password)</small></label>
                    
                    <input type="password" name="cpassword" id="cpassword"/>
                    <label for="cpassword"><strong style="color: #000;">CONFIRM PASSWORD</strong> <small>(Repeat password here)</small></label>
                </div>      <!-- clearfix --><div class="clear"></div><!-- /clearfix -->
                <input class="submit" type="submit" name="submit_first" id="submit_first" value="" />
            </div>      <!-- clearfix --><div class="clear"></div><!-- /clearfix -->


            <!-- #second_step -->
            <div id="second_step">
                
                <div class="form">
                    <input type="text" name="firstname" id="firstname" value="" />
                    <label for="firstname"><strong style="color: #000;">First Name</strong> <small>(e.g. John)</small></label>
                    <input type="text" name="lastname" id="lastname" value="" />
                    <label for="lastname"><strong style="color: #000;">Last Name</strong> <small>(e.g. Musoke)</small></label>
                    <input type="text" name="registrationnumber" id="registrationnumber"  value="" />
                    <label for="lastname"><strong style="color: #000;">Registration Number</strong> <small>(e.g. 2018-B200-10008)</small></label>                   
                </div>      <!-- clearfix --><div class="clear"></div><!-- /clearfix -->
                <input class="submit" type="submit" name="submit_second" id="submit_second" value="" />
            </div>      <!-- clearfix --><div class="clear"></div><!-- /clearfix -->


            <!-- #third_step -->
            <div id="third_step">
               >

                <div class="form">
                    <select id="course" name="course">
                        <option value="BSCS"> BSCS</option>
                        <option value="BSIT">BSIT</option>
                    </select>
                    <label for="course">Course <small>(Select your course | program)</small> </label> <!-- clearfix --><div class="clear"></div><!-- /clearfix -->

                    <input type="text" name="telnumber" id="telnumber" value="" />
                    <label for="firstname"><strong style="color: #000;">Telephone Number</strong> <small>(e.g. +256777995841)</small></label>
                    <input type="text" name="email" id="email" value="" />
                    <label for="email">Your email address </label>
                    
                </div>      <!-- clearfix --><div class="clear"></div><!-- /clearfix -->
                <input class="submit" type="submit" name="submit_third" id="submit_third" value="" />
                
            </div>      <!-- clearfix --><div class="clear"></div><!-- /clearfix -->
            
            
            <!-- #fourth_step -->
            <div id="fourth_step">

                <div class="form">
                    <h2 style="text-align: center;">Summary</h2>
                    
                    <table>
                        <tr><td>Username</td><td></td></tr>
                        <tr><td>Password</td><td></td></tr>
                        <tr><td>Tel</td><td></td></tr>
                        <tr><td>Email</td><td></td></tr>
                        <tr><td>Name</td><td></td></tr>
                        <tr><td>Registration Number</td><td></td></tr>
                        <tr><td>Course | Program</td><td></td></tr>
                    </table>
                </div>      <!-- clearfix --><div class="clear"></div><!-- /clearfix -->
                <input class="send submit" type="submit" name="submit_fourth" id="submit_fourth" value="" />            
            </div>
            
        </form>
	</div>
	<div id="progress_bar">
        <div id="progress"></div>
        <div id="progress_text">0% Complete</div>
	</div>
	
</body>
</html>
