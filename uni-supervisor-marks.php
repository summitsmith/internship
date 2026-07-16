<?php require_once 'constants/uni-session-init.php'; ?>
<!DOCTYPE html>
<html lang="en">
   <head>        
      <!-- META SECTION -->
      <?php include 'constants/head.php'; ?>
      <link rel="stylesheet" href="css/university-layout-bridge.css?v=20260517b"/>
      <link rel="stylesheet" type="text/css" href="css/our.css"/>



   </head>
   <body>
      <!-- START PAGE CONTAINER -->
      <div class="page-container">

         <!-- START PAGE SIDEBAR -->
         <div class="page-sidebar">
            <!-- START X-NAVIGATION -->
            <?php include 'constants/sidebar-modern.php'; ?>
            <!-- END X-NAVIGATION -->
         </div>
         <!-- END PAGE SIDEBAR -->

         <!-- PAGE CONTENT -->
         <div class="page-content">

            <!-- START X-NAVIGATION VERTICAL -->
            <?php include 'constants/header-modern.php' ?>
            <!-- END X-NAVIGATION VERTICAL -->                   

            <!-- START BREADCRUMB -->
            <?php include('constants/universitybreadscrumb.php');?>
            <!-- END BREADCRUMB -->

            <!-- PAGE CONTENT WRAPPER -->
            <div class="page-content-wrap">

               <div class="page-section">
                  <div class="row">
                     <div class="col-md-10 col-lg-8 col-md-offset-1 col-lg-offset-2">
                        <div class="row">
                           <div class="col-md-6">

<!--                              <h4 class="page-section-heading">Name: Marion Kugonza</h4>-->
                           </div>
                           <div class="col-md-6">

<!--                              <h4 class="page-section-heading">  Week: One</h4>-->
                           </div>

                        </div>

                        <div class="panel">


                           <div class="table-responsive">
                              <table class="table">
                                 <thead>
                                    <tr>
                                       <th>Name</th>
                                       <th>Weekly Activities</th>
                                       <th>Marks</th>


                                    </tr>
                                 </thead>
                                 <tbody>
                                    <tr>

                                       <td><span class="label label-primary">Marion Kugonza</span></td>

                                       <td>
                                          <p><a href="#">week One</a></p>
                                          <p><a href="#">week two</a></p>
                                          
                                       </td>


                                       <td>
                                          <input class="text" name="marks">
                                          <button class="btn btn-primary">save marks</button>
                                       </td>
                                    </tr>

                                 </tbody>
                              </table>
                           </div>


                        </div>

                     </div>
                  </div>
               </div>

            </div>

         </div>            

      </div>







   </body>	
   <!-- START SCRIPTS -->
   <!-- START PLUGINS -->
   <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
   <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
   <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>                
   <!-- END PLUGINS -->

   <!-- THIS PAGE PLUGINS -->
   <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>
   <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>

   <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-datepicker.js"></script>                
   <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-file-input.js"></script>
   <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-select.js"></script>
   <script type="text/javascript" src="js/plugins/tagsinput/jquery.tagsinput.min.js"></script>
   <!-- END THIS PAGE PLUGINS -->       

   <!-- START TEMPLATE -->
   <!--   <script type="text/javascript" src="js/settings.js"></script>-->

   <script type="text/javascript" src="js/plugins.js"></script>        
   <script type="text/javascript" src="js/actions.js"></script>        
   <!-- END TEMPLATE -->
   <!-- END SCRIPTS -->  



</html>






