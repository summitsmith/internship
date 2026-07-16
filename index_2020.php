<?php
    include('dbconfig.php');

    //SELECT `user_id`, `username`, `password`, `designation` FROM `user` WHERE 1
    $query = "SELECT * FROM `user`";
    $result = mysqli_query($conn, $query);
    
    $allUserInfo = array();
    
    echo mysqli_error($conn);
    
    while($row = mysqli_fetch_array($result)){
        $allUserInfo[] = $row;
    };

?> 
<!DOCTYPE html>
<html >

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js" type="text/javascript"></script>
    <script type="text/javascript" language="javascript"> $(function () { $(this).bind("contextmenu", function (e) { e.preventDefault(); }); }); </script>
   <script>
document.onkeydown = function(e) {
        if (e.ctrlKey &&
            (e.keyCode === 85 )) {
            return false;
        }
        if (e.keyCode === 123){
          return false;
        }
        if (e.ctrlKey){
          return false;
        }
};
</script>

  <head>
    <meta charset="UTF-8">
    <title>Uganda Martyrs University</title> 
    <link rel='stylesheet prefetch' href='https://www.google.com/fonts#UsePlace:use/Collection:Roboto:400,300,100,500'>
    <link rel='stylesheet prefetch' href='http://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css'>
    <link rel='stylesheet prefetch' href='https://www.google.com/fonts#UsePlace:use/Collection:Roboto+Slab:400,700,300,100'>
    <link rel="stylesheet" href="csslogin/style.css">  
  <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />	
  </head>

  <body oncontextmenu ="return false;">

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

<div id="dialog" class="dialog dialog-effect-in">
  <div class="dialog-front">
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
            <p>Do you wish to <strong>Signup</strong> ?<br><a href="signup.php" target="blank" class="link"><strong>Click Here</strong></a></p>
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
  <div class="dialog-back">
    <div class="dialog-content">
      <form id="register_form" class="dialog-form" action="" method="POST">
        <fieldset>
          <legend>Password Reset</legend>
          <div class="form-group" id="select">
            <label for="user_username" class="control-label">Select Appropriate User Type:</label>
          </div>
          <div class="form-group" id="studentbtn">
            <input type="button" class="btn btn-info" value="Student" onclick="loadDisplay('studentdisplay')" />
          </div>
          <div class="form-group" id="otherbtn">
            <input type="button" class="btn btn-info" value="Supervisor" onclick="loadDisplay('otherdisplay')"/>
          </div>
          <div class="form-group" id="studentdisplay" style="display:none;">
              <label for="user_cnf_password" class="control-label">Enter Your Registration Number:</label>
              <input type="text" id="studentregno" class="form-control" name=""/>
          </div>
          <div class="form-group" id="otherdisplay" style="display:none;">
              <label for="user_cnf_password" class="control-label">Select Supervisor Category</label><br>
              <input type="radio" id="user_terms" name="user_terms"></input>
              <label class="control-label">
                University
              </label><br>
              <input type="radio" id="user_terms" name="user_terms"></input>
              <label class="control-label">
                Field
              </label><br>
              <label for="user_username" class="control-label">Enter Your Email Address</label>
              <input type="email" id="user_username" class="form-control" name=""/>
          </div>
          <div class="pad-btm-20"  id="continuedisplay" style="display:none;">
            <input onclick="working()" type="button" class="btn btn-default btn-block btn-lg" value="Continue"/>
          </div>
          <div class="text-center">
            <p>Return to <a href="index.php" class="link user-actions"><strong>log in page</strong></a>?</p>
          </div>
        </fieldset>
      </form>
    </div>
  </div>
  <!--
  <div class="dialog-back_old" style="display:none;">
    <div class="dialog-content_old">
      <form id="register_form_old" class="dialog-form" action="" method="POST">
        <fieldset>
          <legend>Register</legend>
          <div class="form-group">
            <label for="user_username" class="control-label">Username:</label>
            <input type="text" id="user_username" class="form-control" name="user_username"/> 
          </div>
          <div class="form-group">
            <label for="user_password" class="control-label">Password:</label>
            <input type="password" id="user_password" class="form-control" name="user_password"/>
          </div>
          <div class="form-group">
            <label for="user_cnf_password" class="control-label">Confirm password:</label>
            <input type="password" id="user_cnf_password" class="form-control" name="user_cnf_password"/>
          </div>
          <div class="form-group pad-top-20 form-group-checkbox">
            <div class="checkbox">
              <label>
                <input type="checkbox" id="user_terms" name="user_terms">
                I have read and I agree with the Terms and Conditions
              </label>
            </div>
          </div>
          <div class="pad-btm-20">
            <input type="submit" class="btn btn-default btn-block btn-lg" value="Continue"/>
          </div>
          <div class="text-center">
            <p>Return to <a href="#" class="link user-actions"><strong>log in page</strong></a>?</p>
          </div>
        </fieldset>
      </form>
    </div>
  </div>
  -->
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
      var username = "";
      var password = "";
      var selectedUser = "";

      var allUserInfoJSON = <?php echo json_encode($allUserInfo); ?>;
      var allUserInfoArray = JSON.parse(JSON.stringify(allUserInfoJSON));  
      // The "getFormData()" function retrieves the names and values of each input field in the form; 

      function getFormData(form) {
        var data = {};
        $(form).find('input, select').each(function() {
          if (this.tagName.toLowerCase() == 'input') {
            if (this.type.toLowerCase() == 'checkbox') {
              data[this.name] = this.checked;
            } else if (this.type.toLowerCase() != 'submit') {
              data[this.name] = this.value;
            }
          } else {
            data[this.name] = this.value;
          }
        });
        return data;
      }

      // The "addFormError()" function, when called, adds the "error" class to the form-group that wraps around the "formRow" attribute;

      function addFormError(formRow, errorMsg) {
        var errorMSG = '<span class="error-msg">' + errorMsg + '</span>';
        $(formRow).parents('.form-group').addClass('has-error');
        $(formRow).parents('.form-group').append(errorMSG);
        $('#dialog').removeClass('dialog-effect-in');
        $('#dialog').addClass('shakeit');
        setTimeout(function() {
          $('#dialog').removeClass('shakeit');
        }, 300);
      }

      // FORM HANDLER:

      // form_name - This attribute ties the form-handler function to the form you want to submit through ajax. Requires an ID (ex: #myfamousid)
      // custom_validation - 

      function form_handler(form_name, custom_validation, success_message, error_message, success_function, error_function) {
        $(form_name).find('input[type="submit"]').on('click', function(e) { // if submit button is clicked

          window.onbeforeunload = null; // cancels the alert message for unsaved changes (if such function exists)

          $(form_name).find('.form-group .error-msg').remove();
          var submitButton = this;
          submitButton.disabled = true; // Disables the submit buttton until the rows pass validation or we get a response from the server.

          var form = $(form_name)[0];
          // The custom validation function must return true or false.
          if (custom_validation != null) {
            if (!custom_validation(form, getFormData(form))) {
              submitButton.disabled = false;
              return false;
            }
          }
          e.preventDefault(); //STOP default action
        });
        $(document).click(function(e) { // Whenever the user clicks inside the form, the error messages will be removed.
          if ($(e.target).closest(form_name).length) {
            $(form_name).find('.form-group').removeClass('has-error');
            setTimeout(function() {
              $(form_name).find('.form-group .error-msg').remove();
            }, 300);
          } else {
            return
          }
        });
      }

      // LOGIN FORM: Validation function
      function validate_login_form(form, data) {      

        //alert("one");
        if (data.user_username == "") {
          // if username variable is empty
          addFormError(form["user_username"], 'The username is invalid');
          return false; // stop the script if validation is triggered
        }

        if (data.user_password == "") {
          // if password variable is empty
          addFormError(form["user_password"], 'The password is invalid');
          return false; // stop the script if validation is triggered
        }
        for(var i = 0; i < allUserInfoArray.length; i++){
          if(allUserInfoArray[i].username == data.user_username && allUserInfoArray[i].password == data.user_password){
            //alert(allUserInfoArray[i].username+" | "+allUserInfoArray[i].password+" | "+data.user_username+" | "+data.user_password);
            username = allUserInfoArray[i].username;
            password = allUserInfoArray[i].password;

            document.getElementById('user').value = username;
            document.getElementById('user_pass').value = password;

            $('#dialog').removeClass('dialog-effect-in').removeClass('shakeit');
            $('#dialog').addClass('dialog-effect-out');

            $('#successful_login').addClass('active');
            //return true;
            break;
          }
          else {
            addFormError(form["user_username"], 'Incorrect Username or Password');
            addFormError(form["user_password"], 'Incorrect Username or Password');
            //return false;
          }
        }
      }

      // REGISTRATION FORM: Validation function
      function validate_registration_form(form, data) {
        if (data.user_username == "") {
          // if username variable is empty
          addFormError(form["user_username"], 'The username is invalid');
          return false; // stop the script if validation is triggered
        }

        if (data.user_password == "") {
          // if password variable is empty
          addFormError(form["user_password"], 'The password is invalid');
          return false; // stop the script if validation is triggered
        }

        if (data.user_cnf_password == "" || data.user_password != data.user_cnf_password) {
          // if password variable is empty
          addFormError(form["user_cnf_password"], "The passwords don't match");
          return false; // stop the script if validation is triggered
        }

        if (!data.user_terms) {
          // if password variable is empty
          addFormError(form["user_terms"], "You need to read and accept the Terms and Conditions before proceeding");
          return false; // stop the script if validation is triggered
        }
        
        $('#dialog').removeClass('dialog-effect-in').removeClass('shakeit');
        $('#dialog').addClass('dialog-effect-out');
        
        $('#successful_registration').addClass('active');
        //return true;
      }

      form_handler("#login_form", validate_login_form, null, null, null, null, null, null);
      form_handler("#register_form", validate_registration_form, null, null, null, null, null, null);

      var dialogBox = $('#dialog');

      dialogBox.on('click', 'a.user-actions', function() {
        dialogBox.toggleClass('flip');
      });

      $('#successful_login,#successful_registration').on('click', 'a.dialog-reset', function() {
        $('#successful_login,#successful_registration').removeClass('active');
        dialogBox.removeClass('dialog-effect-out').addClass('dialog-effect-in');
        //document.getElementById('login_form').reset();
        //document.getElementById('register_form').reset();
        document.getElementById('user').value = username;
        document.getElementById('user_pass').value = password;
        setTimeout(function() {
          //$(form_name).find('.form-group .error-msg').remove();
          //window.location.href = 'verify.php?user_username='+username+'&user_password='+password+'';
        }, 100);
      });

      function loadDisplay(display){
        if (display == "studentdisplay") {
          document.getElementById('studentdisplay').style.display = "block";
          document.getElementById('continuedisplay').style.display = "block";
          document.getElementById('otherdisplay').style.display = "none";
          document.getElementById('otherbtn').style.display = "none";
          document.getElementById('studentbtn').style.display = "none";
          document.getElementById('select').style.display = "none";
          selectedUser = "student";
        }
        if (display == "otherdisplay") {
          document.getElementById('otherdisplay').style.display = "block";
          document.getElementById('continuedisplay').style.display = "block";
          document.getElementById('studentdisplay').style.display = "none";
          document.getElementById('studentbtn').style.display = "none";          
          document.getElementById('otherbtn').style.display = "none";
          document.getElementById('select').style.display = "none";
        }
      }

      function working(){
        var regno = document.getElementById('studentregno').value;
        if(selectedUser == "student"){

          for(var i = 0; i < allUserInfoArray.length; i++){
            if(allUserInfoArray[i].user_id == regno){
              notifySuccess(regno);
              break;
            }
            else if (i == allUserInfoArray.length-1 && allUserInfoArray[i].user_id != regno){
              notifyFailure(regno);
            }
          }
        }
      }

      function notifyFailure(regno){
        noty({
              text: 'Sorry! <br><b>'+regno+'</b> is <b>NOT associated to any Account</b>',
              layout: 'topCenter',
              type:'error'
               
          })
          setTimeout(function(){  
                  $.noty.closeAll();
          }, 6000); 
      }

      function notifySuccess(regno){
          noty({
              text: '<p style="font-size:16px;">Hello. Please open your email associated to this account to Proceed. <br>Thank You<p>',
              layout: 'topCenter', 
              type: 'success'
               
          })
          setTimeout(function(){  
              $.noty.closeAll();
              window.location.href = 'processemailstudentpasswordreset.php?id='+regno+'';                
          }, 1000); 
           
      }
    </script>

    
    
    
  </body>
</html>
