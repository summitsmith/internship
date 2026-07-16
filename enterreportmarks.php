<?php require_once 'constants/uni-session-init.php'; ?>
<html>
<head>
    <?php include "constants/head.php"; ?>
    <link rel="stylesheet" href="css/university-layout-bridge.css?v=20260517b"/>
    <style type="text/css">
        .supervisor-guide { margin-bottom: 15px; }
        .student-list { max-height: 560px; overflow-y: auto; }
        .score-badge { font-size: 12px; margin-left: 8px; }
        .form-hint { font-size: 12px; color: #6c7a89; margin-top: 3px; }
        .marks-shell { background: #fff; border-radius: 4px; padding: 10px 15px 20px; border: 1px solid #e5e5e5; }
        .marks-shell .panel-heading { border-radius: 4px; }
        .marks-shell .panel-title { font-size: 18px; }
        .chapter-label { font-weight: 600; }
    </style>
    <script type="text/javascript">
        function selectStudent(name, regno) {
            document.getElementById('headname').innerHTML = name + " (" + regno + ")";
            document.getElementById('regnumber').value = regno;
            document.getElementById('selectedStudentHelp').innerHTML = "Selected student: " + name + " (" + regno + ")";
            document.getElementById('submitMarksBtn').disabled = false;
        }

        function validateBeforeSubmit() {
            var reg = document.getElementById('regnumber').value;
            if (!reg || reg.length < 2) {
                alert("Select a student first before submitting marks.");
                return false;
            }
            return true;
        }
    </script>
</head>

<body>
<div class="page-container">
    <div class="page-sidebar">
        <?php include "constants/sidebar-modern.php"; ?>
    </div>

    <div class="page-content">
        <?php include "constants/header-modern.php"; ?>
        <?php include('constants/universitybreadscrumb.php');?>

        <div class="page-content-wrap">
            <div class="row">
                <div class="col-md-12 supervisor-guide">
                    <div class="alert alert-info">
                        <strong>Guide:</strong> 1) Select a student on the left. 2) Enter marks for each report section. 3) Click Submit to save/update report marks.
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h3 class="panel-title">Student Names</h3>
                            <span class="pull-right label label-info">Step 1</span>
                        </div>
                        <div class="panel-body list-group list-group-contacts student-list">
                            <?php
                            include('dbconfig.php');
                            $safeId = mysqli_real_escape_string($conn, $id);
                            $sql = "SELECT student_id, fname, lname FROM student WHERE univ_supervisor_id = '".$safeId."' ORDER BY lname, fname";
                            $result = mysqli_query($conn, $sql);

                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $name = trim($row['fname']." ".$row['lname']);
                                    $reg = $row['student_id'];
                                    echo "<a href=\"#\" class=\"list-group-item\" onclick=\"selectStudent('".htmlspecialchars($name, ENT_QUOTES)."','".htmlspecialchars($reg, ENT_QUOTES)."'); return false;\">";
                                    echo "<span class=\"contacts-title\">".htmlspecialchars($name)."</span>";
                                    echo "<span class=\"pull-right\">".htmlspecialchars($reg)."</span>";
                                    echo "</a>";
                                }
                            } else {
                                echo "<div class=\"alert alert-warning\">No assigned students found. Ask admin to assign students to you.</div>";
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <form action="savestudentreportmarks.php?id=<?php echo urlencode($id);?>" method="POST" onsubmit="return validateBeforeSubmit();">
                        <div class="marks-shell">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title" id="headname">Enter Report Marks</h3>
                                    <span class="pull-right label label-info">Step 2</span>
                                </div>
                                <div class="panel-body">
                                    <input id="regnumber" name="regnumber" type="hidden" value="">
                                    <div class="alert alert-success" id="selectedStudentHelp">Select a student to begin entering marks.</div>

                                    <div class="form-group">
                                        <div class="col-md-7">
                                            <label class="control-label chapter-label pull-right">Chapter 1: Background / Introduction</label>
                                        </div>
                                        <div class="col-md-5">
                                            <input name="chapter1" type="number" min="0" max="10" class="form-control" required>
                                            <div class="form-hint">Out of 10</div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-md-7">
                                            <label class="control-label chapter-label pull-right">Chapter 2: Field Attachment Activities</label>
                                        </div>
                                        <div class="col-md-5">
                                            <input name="chapter2" type="number" min="0" max="10" class="form-control" required>
                                            <div class="form-hint">Out of 10</div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-md-7">
                                            <label class="control-label chapter-label pull-right">Chapter 3: Discussion of Experiences</label>
                                        </div>
                                        <div class="col-md-5">
                                            <input name="chapter3" type="number" min="0" max="10" class="form-control" required>
                                            <div class="form-hint">Out of 10</div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-md-7">
                                            <label class="control-label chapter-label pull-right">Chapter 4: Conclusion & Recommendations</label>
                                        </div>
                                        <div class="col-md-5">
                                            <input name="chapter4" type="number" min="0" max="10" class="form-control" required>
                                            <div class="form-hint">Out of 10</div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-md-7">
                                            <label class="control-label chapter-label pull-right">References</label>
                                        </div>
                                        <div class="col-md-5">
                                            <input name="references" type="number" min="0" max="5" class="form-control" required>
                                            <div class="form-hint">Out of 5</div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-md-7">
                                            <label class="control-label chapter-label pull-right">Others <span class="label label-default score-badge">Title page, TOC, abstract, appendix, etc.</span></label>
                                        </div>
                                        <div class="col-md-5">
                                            <input name="others" type="number" min="0" max="5" class="form-control" required>
                                            <div class="form-hint">Out of 5</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel-footer">
                                    <button type="reset" class="btn btn-default">Clear</button>
                                    <button type="submit" id="submitMarksBtn" class="btn btn-info pull-right" disabled>Submit Report Marks</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "constants/page-scripts.php"; ?>
</body>
</html>
