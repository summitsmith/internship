<?php
include('dbconfig.php');

$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$safeId = mysqli_real_escape_string($conn, $id);

if ($safeId === '') {
    echo "<div class=\"col-md-12\"><div class=\"alert alert-warning\">No student selected.</div></div>";
    exit;
}

$sql = "SELECT * FROM `mark` WHERE `student_id` = '".$safeId."' LIMIT 1";

$result = mysqli_query($conn, $sql);
if (!$result) {
    echo "<div class=\"col-md-12\"><div class=\"alert alert-danger\">Failed to load field evaluation. ".htmlspecialchars(mysqli_error($conn))."</div></div>";
    exit;
}

if (mysqli_num_rows($result) < 1) {
    echo "<div class=\"col-md-12\" id=\"\">";
    echo "    <div class=\"widget widget-info\">";
    echo "        <div class=\"widget-int\"><span class=\"fa fa-frown-o\"></span>";
    echo "            <label class=\"widget-subtitle\" style=\"padding-top: 15px; font-size: 22px;\">";
    echo "                Pending: Field Supervisor has not submitted Evaluation Assessment yet.";
    echo "            </label>";
    echo "        </div>";
    echo "    </div>";
    echo "</div>";
    exit;
}

$row = mysqli_fetch_assoc($result);
$question1 = 'Applied technical skills at work';
$question2 = 'Level of creativity and innovation';
$question3 = 'Ability to identify and solve problems';
$question4 = 'Quality and completeness of assigned work';

$a1 = (int)$row['answer1'];
$a2 = (int)$row['answer2'];
$a3 = (int)$row['answer3'];
$a4 = (int)$row['answer4'];
$a5 = (int)$row['answer5'];
$a6 = (int)$row['answer6'];
$a7 = (int)$row['answer7'];
$a8 = (int)$row['answer8'];
$a9 = (int)$row['answer9'];
$a10 = (int)$row['answer10'];
$a11 = (int)$row['answer11'];
$a12 = (int)$row['answer12'];
$a13 = (int)$row['answer13'];
$a14 = (int)$row['answer14'];

$part1 = $a1 + $a2 + $a3 + $a4 + $a5;   // /25
$part2 = $a6 + $a7 + $a8 + $a9 + $a10;  // /25
$part3 = $a11 + $a12 + $a13 + $a14;     // /20
$totalOut70 = $part1 + $part2 + $part3;
$totalOut50 = round(($totalOut70 / 70) * 50, 0);

if ($totalOut70 <= 0) {
    echo "<div class=\"col-md-12\" id=\"\">";
    echo "    <div class=\"widget widget-info\">";
    echo "        <div class=\"widget-int\"><span class=\"fa fa-frown-o\"></span>";
    echo "            <label class=\"widget-subtitle\" style=\"padding-top: 15px; font-size: 22px;\">";
    echo "                Pending: Field Supervisor has not submitted Evaluation Assessment yet.";
    echo "            </label>";
    echo "        </div>";
    echo "    </div>";
    echo "</div>";
    exit;
}

$comment = '';
?>

<div class="row col-md-4">
    <div class="list-group border-bottom push-down-20">
        <?php
        echo "<a class=\"list-group-item alert-info\" style=\"color:#fff; font-size:15px;\">Part 1: Technical Skills <span class=\"badge badge-default\">".$part1."/25</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">".htmlspecialchars($question1)." <span class=\"badge badge-success\">".$a1."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">".htmlspecialchars($question2)." <span class=\"badge badge-danger\">".$a2."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">".htmlspecialchars($question3)." <span class=\"badge badge-info\">".$a3."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">".htmlspecialchars($question4)." <span class=\"badge badge-warning\">".$a4."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Confidence in technical problem solving <span class=\"badge badge-warning\">".$a5."</span></a>";
        ?>
    </div>
</div>

<div class="row col-md-4">
    <div class="list-group border-bottom push-down-20">
        <?php
        echo "<a class=\"list-group-item alert-info\" style=\"color:#fff; font-size:15px;\">Part 2: Soft Skills <span class=\"badge badge-default\">".$part2."/25</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Communication Skills <span class=\"badge badge-success\">".$a6."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Motivation (Willingness to work) <span class=\"badge badge-info\">".$a8."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Response to work pressure <span class=\"badge badge-warning\">".$a9."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Teamwork and Leadership Skills <span class=\"badge badge-warning\">".$a10."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Relationship at work (supervisors/colleagues/clients) <span class=\"badge badge-danger\">".$a7."</span></a>";
        ?>
    </div>
</div>

<div class="row col-md-4">
    <div class="list-group border-bottom push-down-20">
        <?php
        echo "<a class=\"list-group-item alert-info\" style=\"color:#fff; font-size:15px;\">Part 3: Other Skills <span class=\"badge badge-default\">".$part3."/20</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Punctuality <span class=\"badge badge-success\">".$a11."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Smartness <span class=\"badge badge-danger\">".$a12."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Integrity <span class=\"badge badge-info\">".$a13."</span></a>";
        echo "<a href=\"#\" class=\"list-group-item\">Overall Professional Maturity <span class=\"badge badge-warning\">".$a14."</span></a>";
        ?>
    </div>
</div>

<div class="col-md-12">
    <div class="col-md-4">
        <a class="tile tile-info">
            <?php echo $totalOut50; ?>
            <p>Total Score (Out 50)</p>
        </a>
    </div>
    <div class="row col-md-8">
        <div class="panel panel-info">
            <div class="panel-heading ui-draggable-handle">
                <h3 class="panel-title">General Field Supervisor Comment</h3>
            </div>
            <div class="panel-body">
                <?php
                if ($comment !== '') {
                    echo htmlspecialchars($comment);
                } else {
                    echo "<h4>No comment available</h4>";
                }
                ?>
            </div>
            <div class="panel-footer"></div>
        </div>
    </div>
</div>
