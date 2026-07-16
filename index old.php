<!DOCTYPE html>
<html lang="en" class="body-full-height">
    <head>       
        <!-- META SECTION -->
        <title>student-login</title>            
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        
        
        <!-- END META SECTION -->
        
        <!-- CSS INCLUDE -->        
        <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
        <!-- EOF CSS INCLUDE -->                                    
    </head>
    <body>
        
        <div class="login-container lightmode">
        
            <div class="login-box animated fadeInDown">
                <div class="login-logo" style="height: 70px; background-color:"></div>
                <div class="login-body">
                    <div class="login-title"><strong>Welcome</strong>, Please login</div>
					<!--
						CHECK WHO HAS LOGED IN AND CALL FOR APPROPRIATE FILE
						to do this:
						-	Have one php file that performs password - username match and read the designation 
						-	Depending on the designation, load the right page for that designation
					-->
                    <form action="verify.php" class="form-horizontal" method="post">
						<div class="form-group">
							<div class="col-md-12">
								<input name="username" type="text" class="form-control" placeholder="Username"/>
							</div>
						</div>
						<div class="form-group">
							<div class="col-md-12">
								<input name="password" type="password" class="form-control" placeholder="Password"/>
							</div>
						</div>
						<div class="form-group">
							
							<div class="col-md-12">
								<div class="login-or"></div>
								<button class="btn btn-info btn-lg btn-block" type="submit">Log In</button>
							</div>
						</div>
						<div class="login-subtitle" style="font-family: 'Roboto', sans-serif; font-weight: 100; font-size: 20px;">
							<blockquote class="blockquote-reverse">
	                        	<lable class="label label-default" style="background-color: rgba(247, 246, 249, 0); color: rgba(37, 31, 92, 0.91);" >Don't have an account yet?</lable>

	                        	<a href="http://fost-ucu.ucu.ac.ug/internship/signup.php" target="blank" style="font-weight: normal; font-size: 14px;">
	                        		<lable class="label label-info">Create an account</lable>
	                        	</a>
	                        	<lable class="label label-default">Exclusively for Student Accounts only</lable>
	                        	<a href="mailto:fostinterns2015@gmail.com">
	                        		<lable class="label label-info">For Help Email Us: </lable>
	                        	</a>
							</blockquote>
	                    </div>
                    </form>
                </div>
              
            </div>
            
        </div>
        
    </body>
</html>






