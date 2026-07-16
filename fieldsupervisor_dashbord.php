<html>

<head>

<?php require_once 'constants/field-session-init.php'; ?>

<?php include "constants/head.php"; ?>





</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebarfield.php"; ?>

</div>

<div class="page-content">
<?php include "constants/topbar.php"; ?>
		
	<!-- START BREADCRUMB -->
	<ul class="breadcrumb">
		<li><a href="#">Home</a></li>                    
		<li class="active">Dashboard</li>
	</ul>
	<!-- END BREADCRUMB -->   
	
	                
	<!-- PAGE CONTENT WRAPPER -->
	<div class="page-content-wrap">
		<div class="dashboard-hero">
			<h2>Field Supervisor Dashboard</h2>
		</div>
		
		<form class="form-horizontal panel panel-default" action="addsupervisor.php" method="POST">  
		<div class="col-md-6" style="padding-top:16px;">  
			<div class="form-group">
				<label class="col-md-3 control-label">First Name</label>
				<div class="col-md-6">                                            
					<div class="input-group">
						<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
						<input id="fname" class="form-control" type="text"></input>
					</div>                                            
					<span class="help-block">e.g. Marion, John, ...</span>
				</div>  
			</div>  
			<div class="form-group">
				<label class="col-md-3 control-label">Last Name</label>
				<div class="col-md-6">                                            
					<div class="input-group">
						<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
						<input id="lastname" class="form-control" type="text"></input>
					</div>                                            
					<span class="help-block">e.g. Basuuta, Ssempa, ...</span>
				</div>
			</div>
			<div class="form-group">
				<label class="col-md-3 control-label">Organisation Name</label>
				<div class="col-md-6">                                            
					<div class="input-group">
						<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
						<input id="organisationname" class="form-control" type="text"></input>
					</div>                                            
					<span class="help-block">e.g. UCU, AirtelUg, ...</span>
				</div>
			</div>
			<div class="form-group">
				<label class="col-md-3 control-label">Tel.No</label>
				<div class="col-md-6">                                            
					<div class="input-group">
						<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
						<input id="tel" class="form-control" type="text"></input>
					</div>                                            
					<span class="help-block">e.g. 0772300308 ...</span>
				</div>
			</div>
		</div>
		<div class="col-md-6"> 
			<div class="form-group">
				<label class="col-md-3 control-label">Email</label>
				<div class="col-md-6">                                            
					<div class="input-group">
						<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
						<input id="email" class="form-control" type="text"></input>
					</div>                                            
					<span class="help-block">e.g. tupuu@hotmail.com, ...</span>
				</div>
			</div>
			<div class="form-group">
				<label class="col-md-3 control-label">Username</label>
				<div class="col-md-6">                                            
					<div class="input-group">
						<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
						<input id="username" class="form-control" type="text"></input>
					</div>                                            
					<span class="help-block">e.g. kugonza12,marion ...</span>
				</div>
			</div>
			<div class="form-group">
				<label class="col-md-3 control-label">password</label>
				<div class="col-md-6">                                            
					<div class="input-group">
						<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
						<input id="password" class="form-control" type="text"></input>
					</div>                                            
					<span class="help-block"></span>
				</div>
			</div>

			<div class="panel-footer">
				<button class="btn btn-default" type="reset">Clear Form</button>                                    
				<button class="btn btn-primary pull-right" type="submit">Submit</button>
			</div>
		</div>
		
	</form>
		<!-- END WIDGETS -->                    
		
		
	</div>
	<!-- END PAGE CONTENT WRAPPER -->    
	
	
</div>


</div>

<?php include "constants/page-scripts.php"; ?>
</body>


</html>