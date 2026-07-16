<html>

<head>
	<?php include "inactivity.php"?>
    <?php
    $id = isset($_GET['id']) ? trim($_GET['id']) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');
    if ($id === '') {
        header("Location:index.php");
        exit;
    }
    $_SESSION["id"] = $id;
    ?>

<?php include "constants/head.php"; ?>
<link rel="stylesheet" href="css/student-layout-bridge.css?v=20260515a"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<style>
    #placement-map-picker {
        width: 100%;
        min-height: 560px;
        border: 1px solid #dce1e8;
        border-radius: 6px;
        margin-top: 8px;
        background: #f8fafc;
    }

    .map-help-text {
        font-size: 12px;
        color: #63748c;
        margin-top: 6px;
    }

    .map-step-title {
        margin-top: 14px;
        margin-bottom: 8px;
        padding: 10px 12px;
        border-left: 4px solid #2b7a3f;
        background: #eef8f0;
        color: #1b4f2a;
        font-weight: 700;
        border-radius: 4px;
    }

    #wizard-validation .stepContainer {
        height: auto !important;
        min-height: 780px;
        overflow: visible !important;
    }

    #step-6 {
        min-height: 760px;
    }

    @media (max-width: 991px) {
        #placement-map-picker {
            min-height: 440px;
        }
    }

    @media (max-width: 576px) {
        #placement-map-picker {
            min-height: 360px;
        }
    }
</style>

<!-- <script type="text/javascript" src="ajax.js"></script> -->
</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebar-modern.php"; ?>

</div>

<div class="page-content">
        <?php include "constants/header-modern.php"; ?>
	<!-- START BREADCRUMB -->
		<?php include('constants/studentbreadscrumb.php');?>
	<!-- END BREADCRUMB -->   
	
	                
	<!-- PAGE CONTENT WRAPPER -->
	<div class="page-content-wrap">
		
		<!-- START WIDGETS -->                    
		<div class="row">
			<!-- START WIZARD WITH SUBMIT BUTTON -->
            <div class="block">
                <h4>Internship Placement Details</h4>                        
                <form method="POST" action="intern-formprocess.php?id=<?php echo $id;?>" role="form" class="form-horizontal" id="wizard-validation" enctype="multipart/form-data">
                <div class="alert alert-info" id="placement-submit-status" style="display:none;">
                    Saving your details... please wait.
                </div>
                <div class="wizard show-submit wizard-validation">
                    <ul>
                        <li>
                            <a href="#step-5">
                                <span class="stepNumber">1</span>
                                <span class="stepDesc">Organisation Details<br /><small>Provide the details about the Organisation where you are doing Internship and Click Next to Proceed</small></span>
                            </a>
                        </li>
                        <li>
                            <a href="#step-6">
                                <span class="stepNumber">2</span>
                                <span class="stepDesc">Field Supervisor Details<br /><small>Provide Details about you Field Supervisor and Click Finish to submit these details</small></span>
                            </a>
                        </li>                                    
                    </ul>
                    <div id="step-5">   

                        <div class="form-group">
                            <label class="col-md-2 control-label">Organisation Name</label>
                            <div class="col-md-4">
                                <input type="text" name="organisationname" class="form-control" placeholder="Organisation name" required="" />
                            </div>
                            <label class="col-md-2 control-label">Telephone Number</label>
                            <div class="col-md-4">
                                <input type="text" name="tel" class="form-control" placeholder="e.g +256779221100" required=""/>
                            </div>
                        </div>
                        <div class="form-group">                                    
                            <label class="col-md-2 control-label">Email</label>
                            <div class="col-md-4">
                                <input type="text" name="email" class="form-control" placeholder="e.g username@gmail.com" required=""/>
                            </div>
                            <label class="col-md-2 control-label">Address | Location</label>
                            <div class="col-md-4">
                                <textarea class="form-control" name="location" rows="5" placeholder="Address may include Location details like street, plot number. May also include Box Office address and others available" required=""></textarea>
                            </div>
                        </div>                                    

                        <div class="form-group">
                            <label class="col-md-2 control-label">Placement End Date</label>
                            <div class="col-md-4">
                                <input type="date" name="placement_end_date" class="form-control" required=""/>
                            </div>
                            <label class="col-md-2 control-label">Attachment Letter</label>
                            <div class="col-md-4">
                                <input type="file" name="placement_attachment_letter" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required=""/>
                                <span class="help-block">Accepted formats: PDF, JPG, JPEG, PNG. Maximum 10MB.</span>
                            </div>
                        </div>

                    </div>
                    <div id="step-6">

                        <div class="form-group">
                            <label class="col-md-2 control-label">First Name</label>
                            <div class="col-md-4">
                                <input type="text" name="fieldFName" class="form-control" placeholder="e.g. John" required=""/>
                            </div>
                            <label class="col-md-2 control-label">Last Name | Surname</label>
                            <div class="col-md-4">
                                <input type="text" name="fieldLName" class="form-control" placeholder="e.g. Kasozi" required=""/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">Mobile Phone Number</label>
                            <div class="col-md-4">
                                <input type="text" name="fieldTel" class="form-control" placeholder="e.g. +256773098765" required=""/>
                            </div>
                            <label class="col-md-2 control-label">E-mail</label>
                            <div class="col-md-4">
                                <input type="text" name="fieldEmail" class="form-control" placeholder="e.g. username@gmail.com" required=""/>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-12 control-label" style="text-align:left;">Pick Location on Map</label>
                            <div class="col-md-12">
                                <div class="map-step-title">Final Step: Pin Exact Location</div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" id="map-search-location" class="form-control" placeholder="Search place name or address e.g Mukono, Uganda"/>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="button" class="btn btn-default" id="map-search-btn"><i class="fa fa-search"></i> Find on Map</button>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="button" class="btn btn-info" id="map-use-address-btn"><i class="fa fa-location-arrow"></i> Use Address Box</button>
                                    </div>
                                </div>
                                <div id="placement-map-picker"></div>
                                <div class="map-help-text">Click the exact placement point on the map to capture latitude and longitude.</div>
                                <input type="hidden" name="map_latitude" id="map_latitude" required=""/>
                                <input type="hidden" name="map_longitude" id="map_longitude" required=""/>
                                <input type="hidden" name="map_location_label" id="map_location_label"/>
                                <div class="map-help-text" id="selected-map-coords">No map point selected yet.</div>
                            </div>
                        </div>

                    </div>                                                                                                            
                </div>
                </form>
            </div>                        
            <!-- END WIZARD WITH SUBMIT BUTTON -->
		</div>
		<!-- END WIDGETS -->    
	</div>
	<!-- END PAGE CONTENT WRAPPER -->  
</div>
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

        <script type="text/javascript" src="html/js/plugins/smartwizard/jquery.smartWizard-2.0.min.js"></script>        
        <script type="text/javascript" src="html/js/plugins/jquery-validation/jquery.validate.js"></script>
        
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-datepicker.js"></script>                
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-file-input.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-select.js"></script>
        <script type="text/javascript" src="html/js/plugins/tagsinput/jquery.tagsinput.min.js"></script>
        <!-- END THIS PAGE PLUGINS -->       
        
        <!-- START TEMPLATE -->
       
        
        <script type="text/javascript" src="html/js/plugins.js"></script>        
        <script type="text/javascript" src="html/js/actions.js"></script>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#wizard-validation').on('submit', function() {
                    $('#placement-submit-status').show();
                });

                var map = null;
                var marker = null;

                function refreshPlacementMapSize() {
                    if (!map) {
                        return;
                    }
                    var refreshDelays = [80, 220, 500, 900];
                    for (var i = 0; i < refreshDelays.length; i++) {
                        (function(delay) {
                            setTimeout(function () {
                                map.invalidateSize(true);
                            }, delay);
                        })(refreshDelays[i]);
                    }
                }

                function setPickedPoint(lat, lng, label) {
                    if (!map) {
                        return;
                    }
                    var latNum = Number(lat);
                    var lngNum = Number(lng);

                    if (isNaN(latNum) || isNaN(lngNum)) {
                        return;
                    }

                    if (marker) {
                        marker.setLatLng([latNum, lngNum]);
                    } else {
                        marker = L.marker([latNum, lngNum], {draggable: true}).addTo(map);
                        marker.on('dragend', function (event) {
                            var p = event.target.getLatLng();
                            setPickedPoint(p.lat, p.lng, $('#map_location_label').val());
                        });
                    }

                    $('#map_latitude').val(latNum.toFixed(7));
                    $('#map_longitude').val(lngNum.toFixed(7));
                    if (label) {
                        $('#map_location_label').val(label);
                    }
                    $('#selected-map-coords').text('Selected: Lat ' + latNum.toFixed(7) + ', Lng ' + lngNum.toFixed(7));
                    map.panTo([latNum, lngNum]);
                }

                function initializePlacementMapIfNeeded() {
                    if (map) {
                        refreshPlacementMapSize();
                        return;
                    }

                    map = L.map('placement-map-picker').setView([0.3476, 32.5825], 10);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);

                    map.on('click', function (e) {
                        setPickedPoint(e.latlng.lat, e.latlng.lng, $('#map-search-location').val());
                    });

                    refreshPlacementMapSize();
                }

                function findOnMap(queryText) {
                    var query = $.trim(queryText || '');
                    if (query === '') {
                        return;
                    }

                    initializePlacementMapIfNeeded();

                    $.getJSON('https://nominatim.openstreetmap.org/search', {
                        format: 'json',
                        limit: 1,
                        q: query
                    }).done(function (data) {
                        if (Array.isArray(data) && data.length > 0) {
                            setPickedPoint(data[0].lat, data[0].lon, query);
                            map.setView([Number(data[0].lat), Number(data[0].lon)], 14);
                        }
                    });
                }

                $('#map-search-btn').on('click', function () {
                    findOnMap($('#map-search-location').val());
                });

                $('#map-use-address-btn').on('click', function () {
                    findOnMap($('textarea[name="location"]').val());
                });

                $(window).on('resize', refreshPlacementMapSize);
                $(document).on('click', 'a[href="#step-6"], .buttonNext, .buttonFinish', function () {
                    setTimeout(function () {
                        initializePlacementMapIfNeeded();
                        refreshPlacementMapSize();
                    }, 120);
                });

                // Ensure map initializes when step 2 is already active or opened by keyboard navigation.
                setTimeout(function () {
                    if ($('#step-6').is(':visible')) {
                        initializePlacementMapIfNeeded();
                    }
                }, 180);

                $('#wizard-validation').on('submit', function (event) {
                    initializePlacementMapIfNeeded();
                    if ($.trim($('#map_latitude').val()) === '' || $.trim($('#map_longitude').val()) === '') {
                        event.preventDefault();
                        $('#placement-submit-status').hide();
                        alert('Please pick the internship location on the map before submitting.');
                    }
                });
            });
        </script>
        <!-- END TEMPLATE -->
    <!-- END SCRIPTS -->  
</body>


</html>
