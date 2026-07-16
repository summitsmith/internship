<?php
include('dbconfig.php');

$fieldId = isset($_GET['id']) ? $_GET['id'] : '';
$studentId = isset($_GET['regno']) ? $_GET['regno'] : '';
$safeStudentId = mysqli_real_escape_string($conn, $studentId);

$weeks = array('Week 1','Week 2','Week 3','Week 4','Week 5','Week 6','Week 7','Week 8','Week 9','Week 10','Week 11','Week 12');
$result = mysqli_query($conn, "SELECT weeknumber FROM logbookcoments WHERE studentid = '$safeStudentId'");
$enteredWeeks = array();

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $enteredWeeks[] = $row['weeknumber'];
    }
}

$availableWeeks = array_values(array_diff($weeks, $enteredWeeks));
?>

<div class="legacy-fragment legacy-comment-editor">
    <div class="block">
        <div class="legacy-form-grid">
            <div>
                <h3 class="legacy-week-picker-title">Select a week</h3>
                <?php if (!empty($availableWeeks)): ?>
                    <div class="legacy-week-options">
                        <?php foreach ($availableWeeks as $index => $weekLabel): ?>
                            <label class="legacy-week-option">
                                <input type="radio" name="weeknumradio" value="<?php echo htmlspecialchars($weekLabel); ?>" <?php echo $index === 0 ? 'checked="checked"' : ''; ?>>
                                <span><?php echo htmlspecialchars($weekLabel); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="legacy-empty-state">All weekly comments for this student have already been submitted.</div>
                <?php endif; ?>
            </div>

            <div>
                <h3 class="legacy-form-section-title">Week's Comment</h3>
                <textarea class="form-control summernote" id="commenttext" rows="10" placeholder="Type your comment here" required=""></textarea>
            </div>

            <div>
                <input type="hidden" id="stdregno" value="<?php echo htmlspecialchars($studentId); ?>">
                <input type="hidden" id="fieldid" value="<?php echo htmlspecialchars($fieldId); ?>">
                <button class="btn btn-primary" id="saveButton" type="button" onclick="saveComment()">
                    <span class="fa fa-save"></span> Save Comment
                </button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
        	var clean;

        	function cleanText(text){
        		clean = text.replace(/[^\w\s\@\.\,\;\/\*\}\{\=\+\_\)\(\&\^\%\$\#\!]/gi, '');
        		return clean;
        	}

        	function saveCommentToDB(){
        		var selectedWeek = document.querySelector('input[name=\"weeknumradio\"]:checked');
        		if (!selectedWeek) {
        			return;
        		}
        		var weeknum = selectedWeek.value;
        		var commenttext = document.getElementById('commenttext').value;
        		
        		//cleaned text without apostrophe
        		var desiredCommentText = commenttext.replace(/[^\w\s\@\.\,\;\/\*\}\{\=\+\_\)\(\&\^\%\$\#\!]/gi, '');

        		var regno = document.getElementById('stdregno').value;
        		var fieldid = document.getElementById('fieldid').value;
               // alert(weeknum);
               // alert(weeknum);
                //alert(regno);
               // alert(fieldid);
                //,
                //$.get("savesale.php?drugs="+drugs+"&quantities="+quantities ,function (data, status){
                $.get("savecomment.php?weeknumber="+encodeURIComponent(weeknum)+"&comment="+encodeURIComponent(desiredCommentText)+"&regnumber="+encodeURIComponent(regno)+"&fieldsupervisorid="+encodeURIComponent(fieldid), function (weeknum, desiredCommentText, regno, fieldid){
                });
        	}


        	function saveComment(){
        		var selectedWeek = document.querySelector('input[name=\"weeknumradio\"]:checked');
        		var weeknum = selectedWeek ? selectedWeek.value : "";
        		var commenttext = document.getElementById('commenttext').value;

        		if(weeknum.length > 0 && commenttext.length > 0){
        			saveCommentToDB();

        			if (selectedWeek) {
        				selectedWeek.checked = false;
        			}
        			document.getElementById('commenttext').value = "";
	                noty({
	                    text: '<span class="fa fa-check"></span> <br> Comment Successfuly Saved',
	                    layout: 'bottomRight', 
	                    type: 'information'                     
	                })
	                /*setTimeout(function(){  
	                    $.noty.closeAll();
	                    location.reload.bind(location);
	                }, 2000);
	                */ 
	               // setTimeout(location.reload.bind(location), 2000);
	                setTimeout(function(){  
	                    location.reload();
	                }, 2000);
        		}
        		else{
        			/*
	                noty({
	                    text: 'Sorry, No comment was Saved. Please fill all required fields',
	                    layout: 'bottomRight', 
	                    type: 'information'                     
	                })
	                setTimeout(function(){  
	                }, 2000);
	                */
	                noty({
                        text: '<span class="fa fa-warning"></span> <br>Sorry, No comment was Saved. Please fill all required fields. <br>Click Ok to Continue',
                        layout: 'bottomRight',
                        buttons: [
                                {addClass: 'btn btn-success btn-clean', text: 'Ok', onClick: function($noty) {
                                    $noty.close();
                                    //noty({text: 'You clicked "Ok" button', layout: 'topRight', type: 'success'});
                                }
                                }
                            ]
                    })   ;
        		}

        		

            /*
        		var weeknum = document.getElementById('weeknum').value;
        		var commenttext = document.getElementById('commenttext').value;
        		var regno = document.getElementById('stdregno').value;
        		var fieldid = document.getElementById('fieldid').value;

        		$.get("savecomment.php?amount="+amount+"&quantities="+quantities+"&drugid="+drugid+"&profit="+profit, function (amount, quantities, drugid, profit){
                });
			*/
        	}
        </script>

