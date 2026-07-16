	<?php 
		$name = $_GET['name'];
		$id = $_GET['reg'];
		$lecturerid = $_GET['id'];
	?>
	<div class="legacy-evaluation-fragment">
	<!--<form class="form-horizontal" role="form" action="evaluationprocess.php?id=<?php echo $id;?>"  method="POST">-->
		<div class="row">     
	        <div class="col-md-12 timeline-item timeline-item-right">     
	            <div class="timeline-body comments" style="margin-top:10px;">
	                <div class="timeline-item-info"><span class="text-muted">Part 1: </span><br>Technical Skills</div>
	                <div class="comment-item timeline-item-content">
	                    <blockquote class="blockquote-success">
		                    <p class="comment-head">
		                        <span class="text-muted"><i class="fa fa-angle-double-right"></i> </span>
		                        e.g. Systems Administration, Networking, Software | Application Development (Programming), Hardware Maintenence, Troubleshooting and Repair, Enduser-Support and others ...
		                        
		                    </p>
	                    </blockquote> 
	                    <p>
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <input type="text" class="form-control" id="question1" onkeyup="myField('question1')" name="question1" required="" placeholder="Technical Skill One"/>
	                            </div>
	                            <div class="col-md-7 pull-right" style="display:none;" id="qn1Div">

	                                <label class="check"><input type="radio" class="iradio" value="5" id="answer1" name="answer1" required="" />Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" id="answer1" name="answer1"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" id="answer1" name="answer1"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" id="answer1" name="answer1"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" id="answer1" name="answer1"/>Poor</label>
	                            </div>

	                        </div>
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <input type="text" class="form-control" id="question2" onkeyup="myField('question2')" name="question2" required="" placeholder="Technical Skill Two"/>
	                            </div>
	                            <div class="col-md-7 pull-right" style="display:none;" id="qn2Div">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer2" required="" />Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer2"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer2"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer2"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer2"/>Poor</label>
	                            </div>
	                        </div>
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <input type="text" class="form-control" id="question3" onkeyup="myField('question3')" name="question3" placeholder="Technical Skill Three"/>
	                            </div>
	                            <div class="col-md-7 pull-right" style="display:none;" id="qn3Div">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer3"/>Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer3"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer3"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer3"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer3"/>Poor</label>
	                            </div>
	                        </div>
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <input type="text" class="form-control" id="question4" onkeyup="myField('question4')" name="question4" placeholder="Technical Skill Four"/>
	                            </div>
	                            <div class="col-md-7 pull-right" style="display:none;" id="qn4Div">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer4"/>Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer4"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer4"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer4"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer4"/>Poor</label>
	                            </div>
	                        </div>
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Confidence in technical Problem Solving</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer5" required="" />Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer5"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer5"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer5"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer5"/>Poor</label>
	                            </div>
	                        </div> 
	                    </p>
	                </div>     
	            </div>                                                                 
	            <div class="timeline-body comments"  style="margin-top:10px;">
	                <div class="timeline-item-info"><span class="text-muted">Part 2: </span><br>Soft Skills</div>
	                <div class="comment-item timeline-item-content">
		                <blockquote class="blockquote-warning">
		                    <p class="comment-head">
		                        <span class="text-muted"><i class="fa fa-angle-double-right"></i> </span>Please kindly assess the soft skills of <b><?php echo $name;?></b>, according to the parameters below
		                    </p>
		                </blockquote>
	                    <p>

	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Communication Skills</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer6" required="" />Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer6"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer6"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer6"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer6"/>Poor</label>
	                            </div>
	                        </div> 
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Relationship at work (with Supervisors, colleagues and clients)</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer7"/>Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer7"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer7"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer7"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer7"/>Poor</label>
	                            </div>
	                        </div> 
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Motivation (Willingness to work)</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer8"/>Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer8"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer8"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer8"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer8"/>Poor</label>
	                            </div>
	                        </div> 
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Response to work pressure</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer9"/>Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer9"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer9"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer9"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer9"/>Poor</label>
	                            </div>
	                        </div>
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Teamwork and Leader Skills</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer10"/>Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer10"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer10"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer10"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer10"/>Poor</label>
	                            </div>
	                        </div> 
	                    </p>
	                </div>     
	            </div>                                                         
	            <div class="timeline-body comments"  style="margin-top:10px;">                                
	                <div class="timeline-item-info"><span class="text-muted">Part 3: </span><br>Other Skills</div>
	                <div class="comment-item timeline-item-content">
		                <blockquote class="blockquote-info">
		                    <p class="comment-head">
		                        <span class="text-muted"><i class="fa fa-angle-double-right"></i> </span>Please kindly assess the other skills of <b><?php echo $name;?></b> according to the parameters below
		                    </p>
		                </blockquote>
	                    <p>
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Punctuality (Time Management and/or Keeping)</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer11" required="" />Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer11"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer11"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer11"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer11"/>Poor</label>
	                            </div>
	                        </div> 
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Smartness or Dresscode</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer12"/>Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer12"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer12"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer12"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer12"/>Poor</label>
	                            </div>
	                        </div> 
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Integrity</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer13"/>Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer13"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer13"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer13"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer13"/>Poor</label>
	                            </div>
	                        </div> 
	                        <div class="form-group col-md-12">
	                            <div class="col-md-4">
	                                <label class="control-label">Overall Professional Maturity</label>
	                            </div>
	                            <div class="col-md-7 pull-right">
	                                <label class="check"><input type="radio" class="iradio" value="5" name="answer14"/>Excellent</label>
	                                <label class="check"><input type="radio" class="iradio" value="4" name="answer14"/>Very Good</label>
	                                <label class="check"><input type="radio" class="iradio" value="3" name="answer14"/>Satisfactory</label>
	                                <label class="check"><input type="radio" class="iradio" value="2" name="answer14"/>Needs Improvement</label>
	                                <label class="check"><input type="radio" class="iradio" value="1" name="answer14"/>Poor</label>
	                            </div>
	                        </div> 
	                    </p>
	                </div>  
	            </div>                                                        
	            <div class="timeline-body comments" style="margin-top:10px;">
	                <div class="timeline-item-info"><span class="text-muted">Part 4: </span><br>General Comment</div>
	                <div class="comment-item timeline-item-content">
		                <blockquote class="blockquote-default">
		                    <p class="comment-head">
		                        <span class="text-muted"><i class="fa fa-angle-double-right"></i></span> Please drop a Comment for <b><?php echo $name;?></b>
		                    </p>
		                </blockquote>                                   
	                </div>                         
	                <div class="comment-write">                                                
	                    <textarea id="fieldcomment" name="fieldcomment" class="form-control" placeholder="Write a comment" rows="5"></textarea>
	                </div>
	                <div class="row panel-footer">    
	                        <div class="btn-group col-md-8" >                                            
	                            <button style="margin-left:25%; margin-right:25%;" class="btn btn-lg btn-info btn-block" onclick="myfunction()" type="button">Submit | Save Evaluation</button>                                        
	                        </div> 
	                </div> 
	            </div>
	        </div>
	    </div>
	<!--</form>  -->
		<script type="text/javascript">
        	var name = "<?php echo $name;?>";
        	var regno = "<?php echo $id;?>";
        	var lecturerid = "<?php echo $lecturerid;?>";
    		var marks;
    		marks = Number(marks);
    		var ans1,ans2,ans3,ans4,ans5,ans6,ans7,ans8,ans9,ans10,ans11,ans12,ans13,ans14;
    		var qn1,qn2,qn3,qn4,comment;
    		var countqn;

        	function myfunction(){
        		if($('input[name=answer1]:checked').val()== undefined){
        			ans1 = 0;
        		}else{        			
        			ans1 = Number($('input[name=answer1]:checked').val());
        		}
        		if($('input[name=answer2]:checked').val()== undefined){
        			ans2 = 0;
        		}else{
        			ans2 = Number($('input[name=answer2]:checked').val());
        		}
        		if($('input[name=answer3]:checked').val()== undefined){
        			ans3 = 0;
        		}else{
        			ans3 = Number($('input[name=answer3]:checked').val());
        		}
        		if($('input[name=answer4]:checked').val()== undefined){
        			ans4 = 0;
        		}else{
        			ans4 = Number($('input[name=answer4]:checked').val());
        		}       		
        		ans5 = Number($('input[name=answer5]:checked').val());
        		ans6 = Number($('input[name=answer6]:checked').val());
        		ans7 = Number($('input[name=answer7]:checked').val());
        		ans8 = Number($('input[name=answer8]:checked').val());
        		ans9 = Number($('input[name=answer9]:checked').val());
        		ans10 = Number($('input[name=answer10]:checked').val());
        		ans11 = Number($('input[name=answer11]:checked').val());
        		ans12 = Number($('input[name=answer12]:checked').val());
        		ans13 = Number($('input[name=answer13]:checked').val());
        		ans14 = Number($('input[name=answer14]:checked').val());
        		qn1 = document.getElementById('question1').value;
        		qn2 = document.getElementById('question2').value;
        		qn3 = document.getElementById('question3').value;
        		qn4 = document.getElementById('question4').value;
        		comment = document.getElementById('fieldcomment').value;
        		if(comment.length>0){
        			comment = document.getElementById('fieldcomment').value;
        		}else{
        			comment = "";
        		}
        		//alert(ans1+" | "+ans2+" | "+ans3+" | "+ans4+" | "+ans5+" | "+ans6+" | "+ans7+" | "+ans8+" | "+ans9+" | "+ans10+" | "+ans11+" | "+ans12+" | "+ans13+" | "+ans14+" | ");

        		if(!(qn1.length > 0 && qn2.length > 0  || qn3.length>0 && qn4.length>0 || 
        			qn4.length>0 && qn1.length>0 || qn2.length>0 || qn4.length>0 || 
        			qn1.length>0 && qn3.length>0 || qn2.length>0 && qn4.length>0)){
						noty({
						    text: 'Sorry! <br>Please fill at least two areas in Part 1 - Technical Skills ...',
						    layout: 'topCenter',
						    type:'success'
						})
						setTimeout(function(){  
						  $.noty.closeAll();
						  //location.reload(); 
						}, 4000);
        		}
        		else if($('input[name=answer5]:checked').val()== undefined||$('input[name=answer6]:checked').val()== undefined||$('input[name=answer7]:checked').val()== undefined||$('input[name=answer8]:checked').val()== undefined||$('input[name=answer9]:checked').val()== undefined||$('input[name=answer10]:checked').val()== undefined||$('input[name=answer11]:checked').val()== undefined||$('input[name=answer12]:checked').val()== undefined||$('input[name=answer13]:checked').val()== undefined||$('input[name=answer14]:checked').val()== undefined){
        		//if(ans5,ans6,ans7,ans8,ans9,ans10,ans11,ans12,ans13,ans14 == undefined){
        			noty({
						    text: 'Sorry! <br>One or More radio buttons was not checked. Please Scroll through the page to evaluate correctly ...',
						    layout: 'topCenter',
						    type:'success'
						})
						setTimeout(function(){  
						  $.noty.closeAll();
						  //location.reload(); 
						}, 5000);
        		}
        		else if(qn1.length>0 && $('input[name=answer1]:checked').val()==undefined || qn2.length>0 && $('input[name=answer2]:checked').val()==undefined || qn3.length>0 && $('input[name=answer3]:checked').val()==undefined || qn4.length>0 && $('input[name=answer4]:checked').val()==undefined){
        			noty({
						    text: 'Sorry! <br>One or More radio buttons (in Part 1 - Technical Skills) was not checked for the corresponding Fields answered. Please Scroll through the page to evaluate correctly ...',
						    layout: 'topCenter',
						    type:'success'
						})
						setTimeout(function(){  
						  $.noty.closeAll();
						  //location.reload(); 
						}, 10000);
        		}
        		else {
        			computeMarks();
        			if(marks>0){
	        			noty({
	                        text: '<h2>'+name+'</h2><h3> Scores = <span class="label label-default">'+marks+' %</span></h3>.<br><p>Do you want to Proceed and Save?</p>',
	                        layout: 'topRight',
	                        type:'information',
	                        buttons: [
	                                {addClass: 'btn btn-success btn-clean', text: 'Yes | Save',type:'information', onClick: function($noty) {
	                                    $noty.close();
	                                    saveEvaluation();
	                                    //$.noty.closeAll();
	                                }
	                                },
	                                {addClass: 'btn btn-danger btn-clean', text: 'No | Cancel',type:'information', onClick: function($noty) {
	                                    $.noty.closeAll();
	                                    }
	                                }
	                            ]
	                    });
	        		}
	        		else{
	        			noty({
	                        text: 'Sorry! <br>One or More radio buttons was not checked. Please Scroll through the page to evaluate correctly ...',
	                        layout: 'topCenter',
	                       	type: 'success'
	                    })
						setTimeout(function(){  
						  $.noty.closeAll();
						}, 5000);
	        		}
        		}
        	}
        	function saveEvaluation(){
        		var contentArray  = new Array();
        		contentArray.push(qn1);
        		contentArray.push(qn2);
        		contentArray.push(qn3);
        		contentArray.push(qn4);
        		contentArray.push(ans1);
        		contentArray.push(ans2);
        		contentArray.push(ans3);
        		contentArray.push(ans4);
        		contentArray.push(ans5);
        		contentArray.push(ans6);
        		contentArray.push(ans7);
        		contentArray.push(ans8);
        		contentArray.push(ans9);
        		contentArray.push(ans10);
        		contentArray.push(ans11);
        		contentArray.push(ans12);
        		contentArray.push(ans13);
        		contentArray.push(ans14);
        		contentArray.push(comment);
        		contentArray.push(lecturerid);
        		contentArray.push(regno);
        		
        		var contentDataText = JSON.stringify(contentArray);

        		//$.get("savesale.php?amount="+amount+"&quantities="+quantities+"&drugid="+drugid+"&profit="+profit, function (amount, quantities, drugid, profit){
        		/*
        		$.get("evaluationprocess.php?answer1="+ans1+"&answer2="+ans2+"&answer3="+ans3+"&answer4="+ans4+"&answer5="+ans5+"&answer6="+ans6+"&answer7="+ans7+"&answer8="+ans8+"&answer9="+ans9+"&answer10="+ans10+"&answer11="+ans11+"&answer12="+ans12+"&answer13="+ans13+"&answer14="+ans14+"&comment="+comment+"&lecturerid="+lecturerid+"&question1="+qn1+"&question2="+qn2+"&question3="+qn3+"&question4="+qn4+"&regno="regno, function (ans1,ans2,ans3,ans4,ans5,ans6,ans7,ans8,ans9,ans10,ans11,ans12,ans13,ans14,comment,lecturerid,qn1,qn2,qn3,qn4,regno){}); 
        		*/
        		$.get("evaluationprocess.php?contentDataText="+encodeURIComponent(contentDataText), function(data){
        			if (data && data.ok) {
        				noty({
						    text: 'Evaluation saved successfully.',
						    layout: 'topCenter',
						    type:'success'
						});
						setTimeout(function(){
						  $.noty.closeAll();
						  location.reload();
						}, 2500);
        			} else {
        				noty({
						    text: (data && data.message) ? data.message : 'Unable to save evaluation now. Please try again.',
						    layout: 'topCenter',
						    type:'error'
						});
        			}
        		}, "json").fail(function () {
        			noty({
					    text: 'Failed to reach the server. Please try again.',
					    layout: 'topCenter',
					    type:'error'
					});
        		});
        		     		
        	}
        	function computeMarks(){
        		marks = 0;
        		if(qn1.length>0){
        			if(ans1>0)
        				marks = (marks+ans1);
	        		
        		};
        		if(qn2.length>0){
        			if(ans2>0)
        				marks = (marks+ans2);
        			
        		};
        		if(qn3.length>0){
        			if(ans3>0)
        				marks = (marks+ans3);
        			
        		};
        		if(qn4.length>0){
        			if(ans4>0)
        				marks = (marks+ans4);
        			
        		};
        		computeOthers();
        		
        		computeqnno();
        		marks = ((marks/((10+countqn)*5))*100).toFixed(0);
        	}
        	function computeOthers(){        		
        		if(ans5>0 && ans6>0 && ans7>0 && ans8>0 && ans9>0 && ans10>0 && ans11>0 && ans12>0 && ans13>0 && ans14>0){
        			marks = (marks+ans5+ans6+ans7+ans8+ans9+ans10+ans11+ans12+ans13+ans14);
        		}
        	}
        	function computeqnno(){
        		countqn = 0
    			if(qn1.length>0){
    				countqn++;        				
    			}
    			if(qn2.length>0){
    				countqn++; 
    			}
    			if(qn3.length>0){
    				countqn++; 
    			}
    			if(qn4.length){
    				countqn++; 
    			}
        	}
        	function myField(question){
        		var qn = document.getElementById(question).value;

        		if (question == 'question1') {
        			if(qn.length>0){
        				document.getElementById('qn1Div').style.display = "block";
        			}else{
        				document.getElementById('qn1Div').style.display = "none";
        			}
        		}
        		else if(question == 'question2'){
        			if(qn.length>0){
        				document.getElementById('qn2Div').style.display = "block";
        			}else{
        				document.getElementById('qn2Div').style.display = "none";
        			}
        		}
        		else if(question == 'question3'){
        			if(qn.length>0){
        				document.getElementById('qn3Div').style.display = "block";
        			}else{
        				document.getElementById('qn3Div').style.display = "none";
        			}
        		}
        		else if(question == 'question4'){
        			if(qn.length>0){
        				document.getElementById('qn4Div').style.display = "block";
        			}else{
        				document.getElementById('qn4Div').style.display = "none";
        			}
        		}
        	}
	        </script>
	</div>
