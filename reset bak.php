<?php
    include('dbconfig.php');
    $id = $_GET['id'];
    $username = "";
    $category = "";

    //SELECT `user_id`, `username`, `password`, `designation` FROM `user` WHERE 1
    $query = "SELECT * FROM `user` WHERE `user_id` = '".$id."'";
    $result = mysqli_query($conn, $query);
    
    while($row = mysqli_fetch_array($result)){
      $username = $row['username']; 
      $category = $row['designation'];       
    };

    $allTempid = array(); 

    $sql = "SELECT `recovery_password`, `status`, `date`, `user_id` FROM `password_recovery` WHERE `status` = 'Pending' AND `user_id` = '".$id."'";

    $resultSecond = mysqli_query($conn, $sql);
    echo mysqli_error($conn);

    while ($row = mysqli_fetch_array($resultSecond)) {
      $allTempid[] = $row;
    };
?> 
<!DOCTYPE html>
<html >
  <head>
    <meta charset="UTF-8">
    <title>Simple Login Widget</title>
    <link rel='stylesheet prefetch' href='https://www.google.com/fonts#UsePlace:use/Collection:Roboto:400,300,100,500'>
    <link rel='stylesheet prefetch' href='http://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css'>
    <link rel='stylesheet prefetch' href='https://www.google.com/fonts#UsePlace:use/Collection:Roboto+Slab:400,700,300,100'>
    <link rel="stylesheet" href="csslogin/style.css">   
  </head>

  <body>

    <div id="successful_login" class="fix-middle">
  <div class="container text-center">
    <form action="verify.php" method="POST">      
      <h1>Hello! Welcome back to the Internship System</h1>
      <div class="form-group" style="display:none;">
        <label for="user_username" class="control-label">Username:</label>
        <input type="text" id="user" class="form-control" name="user_username" autofocus/>
      </div>
      <div class="form-group" style="display:none;">
        <label for="user_password" class="control-label">Password:</label>
        <input type="password" id="user_pass" class="form-control" name="user_password"/>
      </div>
        <!--<a href="#" class="link dialog-reset">Rerun the whole thing.</a>-->
        <div class="pad-top-20 pad-btm-10">
            <input type="submit" class="btn btn-default btn-block btn-lg" value="Click here to Continue">
        </div>
    </form>
  </div>
</div>
<div id="successful_registration" class="fix-middle">
  <div class="container text-center">
    <h1>Welcome to the internet!</h1>
    <p>You've successfully managed to register for a nonexistant account in order to test a registration dialog box.<br> If you like it, you are welcomed to use it wherever you want, no strings attached.<br><br><a href="#" class="link dialog-reset">Rerun the whole thing.</a></p>
  </div>
</div>

<div id="dialog" class="dialog dialog-effect-in">
  <div class="dialog-back">
    <div class="dialog-content">
      <form id="login_form" class="dialog-form" action="" method="POST">
        <fieldset>
          <legend>Log in</legend>
          <div class="form-group">
            <label for="user_username" class="control-label">Username:</label>
            <input type="text" id="user_username" class="form-control" name="user_username" autofocus/>
          </div>
          <div class="form-group">
            <label for="user_password" class="control-label">Password:</label>
            <input type="password" id="user_password" class="form-control" name="user_password"/>
          </div>
          <div class="text-center">
            <p>Do you wish to <strong>Signup</strong> ?<br><a href="http://fost-ucu.ucu.ac.ug/internship/signup.php" target="blank" class="link"><strong>Click Here</strong></a></p>
          </div>
          <div class="pad-top-20 pad-btm-20">
            <input type="submit" class="btn btn-default btn-block btn-lg" value="Login">
          </div>
          <div class="text-center pad-top-20">
            <p><strong>Forgotten</strong> Username or Password?<br> <a href="#" class="link user-actions"><strong>Click Here</strong></a></p>
          </div>
        </fieldset>
      </form>
    </div>
  </div>
  
  <div class="dialog-front">
    <div class="dialog-content">
      <form id="register_formlogin_form" class="dialog-form" action="" method="POST">
        <fieldset>
          <legend>Password Reset</legend>
          <div class="form-group">
            <label for="user_username" class="control-label">Username:</label>
            <?php
              if($username != ""){
                echo "<input type=\"text\" disabled=\"\" id=\"userusername\" class=\"form-control\" name=\"user_username\" value=\"$username\" ></input>";
              }
              else{
                echo "<input type=\"text\" disabled=\"\" id=\"userusername\" class=\"form-control\" name=\"user_username\" placeholder=\"No username Found\" ></input>";
              }
            ?>
            
          </div>
          <div class="form-group">
            <label for="user_username" class="control-label">Temporary ID:</label>
            <input type="text" id="tempid" class="form-control" name="tempid" /> 
          </div>
          <div class="form-group">
            <label for="user_password" class="control-label">New Password:</label>
            <input type="password" id="userpassword" class="form-control" name="user_password"/>
          </div>
          <div class="form-group">
            <label for="user_cnf_password" class="control-label">Confirm New password:</label>
            <input type="password" id="usercnfpassword" class="form-control" name="user_cnf_password"/>
          </div>
          <div class="form-group pad-top-20 form-group-checkbox" style="display:none;">
            <div class="checkbox">
              <label>
                <input type="checkbox" id="user_terms" name="user_terms">
                I have read and I agree with the Terms and Conditions
              </label>
            </div>
          </div>
          <div class="pad-btm-20">
            <input onclick="myworkinput()" type="button" class="btn btn-info btn-block btn-lg" value="Continue"></input>
          </div>
          <div class="text-center">
            <p>Return to <a href="http://fost-ucu.ucu.ac.ug/internship/" target="blank" class="link user-actions"><strong>log in page</strong></a>?</p>
            <p>Don't an Account ? <a href="http://fost-ucu.ucu.ac.ug/internship/signup.php" target="blank" class="link"><strong>Signup Here</strong></a></p>
          </div>
        </fieldset>
      </form>
    </div>
  </div>
</div><!--
    <script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>-->

    <script type='text/javascript' src='jslogin/jquery.min.js'></script>
    <script type='text/javascript' src='js/plugins/noty/jquery.noty.js'></script>
    <script type='text/javascript' src='js/plugins/noty/layouts/topCenter.js'></script>
    <script type='text/javascript' src='js/plugins/noty/layouts/topLeft.js'></script>
    <script type='text/javascript' src='js/plugins/noty/layouts/topRight.js'></script>            
    <script type='text/javascript' src='js/plugins/noty/layouts/bottomRight.js'></script>            
    <script type='text/javascript' src='js/plugins/noty/layouts/bottomCenter.js'></script>            
    
    <script type='text/javascript' src='js/plugins/noty/themes/default.js'></script>
    <!--<script src="jslogin/index.js"></script>-->
    <script type="text/javascript">
      var allTempidJSON = <?php echo json_encode($allTempid); ?>;
      var allTempidArray = JSON.parse(JSON.stringify(allTempidJSON)); 
      var userid, tempid, newpass, confnewpass,username;
      var exists; //check if user temporay id matches logged in userid. Return true if no match if found

      function myworkinput(){
        userid = "<?php echo $id;?>";
        category = "<?php echo $category;?>";
        username = document.getElementById('userusername').value;
        tempid = document.getElementById('tempid').value;
        newpass = document.getElementById('userpassword').value;
        confnewpass = document.getElementById('usercnfpassword').value;

       // alert("Uesr ID: "+userid+" Temporary ID: "+tempid+" New Password: "+newpass+" Confirm New Password: "+confnewpass);
        checkExit();
        //if the fields are empty
        if(tempid == "" || newpass == "" || confnewpass == "" || username == "" ){
            noty({
                text: 'Sorry! <br>Invalid <b>Temporary ID, New Password or Confirm New Password</b>',
                layout: 'topCenter',
                type:'error'
                 
            })
            setTimeout(function(){  
                    $.noty.closeAll();
            }, 4000);
        }

        //check if new password does not match with confirm password
        else if(newpass != confnewpass){      
          noty({
                text: 'Sorry! <br><b>New Password and Confirm Password </b> DO NOT Match',
                layout: 'topCenter',
                type:'error'
                 
            })
            setTimeout(function(){  
                    $.noty.closeAll();
            }, 4000);
        }        
        
        else if(exists == true){
          noty({
                text: 'Sorry! <br>Invalid <b>Temporary ID</b>',
                layout: 'topCenter',
                type:'error'
                 
            })
            setTimeout(function(){  
                    $.noty.closeAll();
            }, 4000);
        }
        else if(exists == false) { //proceed if all is correct
          noty({
                text: 'Hello! <br>Your Request is being processed.<br>Please wait ...',
                layout: 'topCenter',
                type:'Information'
                 
            })
            setTimeout(function(){  
              $.noty.closeAll();
              //$("#formareaid").load("resetprocess.php?id="+userid+"&tempid="+tempid+"&desg=student");
              window.location.href = "resetprocess.php?id="+userid+"&tempid="+tempid+"&desg="+category+"&newpass="+newpass+"&username="+username+"";
              //window.location.href = 'processemailstudentpasswordreset.php?id='+regno+'';
            }, 4000);
        }
      }

      function checkExit(){        
        for(var i = 0; i < allTempidArray.length; i++){
          if(allTempidArray[i].recovery_password == tempid && allTempidArray[i].user_id == userid){
            //alert("one");
            exists = false; //match found. Is a valid temporary id matching the userid 
            break;
          }
          else{
            exists = true; //if no match found
          }
        }
      }
    </script>

    
    
    
  </body>
</html>
