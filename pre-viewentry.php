<html>

<head>
<title>NEWENTRY</title>            
<?php include "constants/head.php"; ?>

</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebar.php"; ?>

</div>

<div class="page-content">
<?php include "constants/topbar.php"; ?>

<div class="page-content-wrap">

                    <div class="row">
                        <div class="col-md-12">
                            
                            <form class="form-horizontal">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title"><strong><align="center">Log book</strong></center> </h3>
                                   
                                </div>
								<div class="col-md-6">
                                            
                                            <div class="form-group">                                        
                                                <label class="col-md-3 control-label">Date</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                                                        <input type="text" class="form-control datepicker" value="2016-02-09">                                            
                                                    </div>
                                                    <span class="help-block">Click on input field to get date</span>
                                                </div>
                                            </div>
                                            
                                            
                                          
                                                <label class="col-md-3 control-label">Activity</label>
                                                <div class="col-md-9 col-xs-12">                                            
                                                    <textarea class="form-control" rows="5"></textarea>
                                                    <span class="help-block">Description of the activity</span>
                                                </div>
												
												
												
												
												<div class="btn-group pull-center">
											<button class="btn btn-primary" type="submit">Submit</button>
										</div> 
                                            </div> 
                                           
                                            
                                           
                                            
                                        </div>
                                

                            
</div>


</div>
</div>


<?php include "constants/page-scripts.php"; ?>
</body>


</html>