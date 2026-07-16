<?php require_once 'constants/uni-session-init.php'; ?>
<?php
include('dbconfig.php');

$rates = array(
    'airtime' => 10000,
    'transport_within' => 150000,
    'transport_kampala' => 80000,
    'transport_upcountry' => 140000,
    'scale' => 120000,
    'days' => 3
);

function uniBudgetDistrictFromLocation($location) {
    $value = trim((string)$location);
    if ($value === '') {
        return 'N/A';
    }

    $parts = array_values(array_filter(array_map('trim', explode(',', $value))));
    if (count($parts) > 0) {
        return strtoupper($parts[count($parts) - 1]);
    }

    return strtoupper($value);
}

function uniBudgetTransportToFrom($district, $rates) {
    $urban = array('KAMPALA', 'WAKISO', 'MUKONO', 'ENTEBBE');
    return in_array(strtoupper((string)$district), $urban, true) ? (int)$rates['transport_kampala'] : (int)$rates['transport_upcountry'];
}

$safeId = mysqli_real_escape_string($conn, (string)$id);
$sql = "SELECT
            us.univ_supervisor_id,
            us.fname AS supervisor_fname,
            us.lname AS supervisor_lname,
            s.student_id,
            s.fname AS student_fname,
            s.lname AS student_lname,
            COALESCE(NULLIF(TRIM(s.tel), ''), '') AS student_tel,
            p.organisationname,
            p.location
        FROM universitysupervisor us
        LEFT JOIN student s ON s.univ_supervisor_id = us.univ_supervisor_id
        LEFT JOIN internplacement p ON p.placement_id = s.placement_id
        WHERE us.univ_supervisor_id = '".$safeId."'
        ORDER BY s.student_id ASC";

$result = mysqli_query($conn, $sql);
$loadError = '';
$rows = array();
$districtSeen = array();
$supervisorName = '';

if (!$result) {
    $loadError = mysqli_error($conn);
} else {
    $studentCount = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $candidateName = trim(((string)$row['supervisor_fname']).' '.((string)$row['supervisor_lname']));
        if ($candidateName !== '') {
            $supervisorName = $candidateName;
        }

        if (empty($row['student_id'])) {
            continue;
        }

        $district = uniBudgetDistrictFromLocation((string)$row['location']);
        $districtKey = strtoupper($district);
        $firstDistrictRow = !isset($districtSeen[$districtKey]);
        if ($firstDistrictRow) {
            $districtSeen[$districtKey] = true;
        }

        $firstSupervisorRow = ($studentCount === 0);

        $airtime = (int)$rates['airtime'];
        $transportToFrom = $firstDistrictRow ? uniBudgetTransportToFrom($district, $rates) : 0;
        $scale = $firstDistrictRow ? (int)$rates['scale'] : 0;
        $days = $firstDistrictRow ? (int)$rates['days'] : 0;
        $perDiemTotal = ($firstDistrictRow ? ($scale * $days) : 0);
        $transportWithin = $firstSupervisorRow ? (int)$rates['transport_within'] : 0;
        $total = $airtime + $transportToFrom + $perDiemTotal + $transportWithin;

        $rows[] = array(
            'student_name' => trim(((string)$row['student_fname']).' '.((string)$row['student_lname'])),
            'registration_no' => (string)$row['student_id'],
            'tel' => (string)$row['student_tel'],
            'organization' => (string)$row['organisationname'],
            'district' => $district,
            'airtime' => $airtime,
            'transport_to_from' => $transportToFrom,
            'scale' => $scale,
            'days' => $days,
            'per_diem_total' => $perDiemTotal,
            'transport_within' => $transportWithin,
            'total' => $total
        );

        $studentCount++;
    }
}

$grandTotal = 0;
foreach ($rows as $entry) {
    $grandTotal += (int)$entry['total'];
}
if ($supervisorName === '') {
    $supervisorName = (string)$id;
}
?>
<html>
<head>
<?php include 'constants/head.php'; ?>
<link rel="stylesheet" href="css/university-layout-bridge.css?v=20260517b"/>
<style>
.budget-summary-wrap { padding-top: 18px; }
.budget-summary-cards { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-bottom: 14px; }
.budget-summary-card { background: #ffffff; border: 1px solid #e1e5eb; border-radius: 8px; padding: 12px 14px; }
.budget-summary-label { font-size: 12px; color: #6b7e99; text-transform: uppercase; letter-spacing: 0.3px; }
.budget-summary-value { font-size: 24px; font-weight: 700; color: #1a2332; line-height: 1.2; margin-top: 4px; }
.report-table th, .report-table td { white-space: nowrap; }
.report-table .total-cell { font-weight: 700; color: #0d4f75; }
.muted-note { color: #6b7e99; font-size: 12px; margin-top: 10px; }
</style>
</head>
<body>
<div class="page-container">
    <div class="page-sidebar">
        <?php include 'constants/sidebar-modern.php'; ?>
    </div>

    <div class="page-content">
        <?php include 'constants/header-modern.php'; ?>
        <?php include('constants/universitybreadscrumb.php');?>

        <div class="page-content-wrap budget-summary-wrap">
            <div class="budget-summary-cards">
                <div class="budget-summary-card">
                    <div class="budget-summary-label">University Supervisor</div>
                    <div class="budget-summary-value"><?php echo htmlspecialchars($supervisorName); ?></div>
                </div>
                <div class="budget-summary-card">
                    <div class="budget-summary-label">Students Under You</div>
                    <div class="budget-summary-value"><?php echo number_format(count($rows)); ?></div>
                </div>
                <div class="budget-summary-card">
                    <div class="budget-summary-label">Estimated Total (UGX)</div>
                    <div class="budget-summary-value"><?php echo number_format($grandTotal); ?></div>
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><strong>My Supervision Allowance Summary</strong></h3>
                    <div class="btn-group pull-right">
                        <button class="btn btn-danger dropdown-toggle" data-toggle="dropdown"><i class="fa fa-bars"></i> Export Data</button>
                        <ul class="dropdown-menu animated zoomIn">
                            <li><a href="#" id="exportExcel"><i class="fa fa-file-excel-o"></i> XLS</a></li>
                            <li><a href="#" id="exportPdf"><i class="fa fa-file-pdf-o"></i> PDF</a></li>
                            <li><a href="#" id="exportCsv"><i class="fa fa-file-text-o"></i> CSV</a></li>
                        </ul>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if ($loadError !== '') { ?>
                        <div class="alert alert-danger">Failed to load summary: <?php echo htmlspecialchars($loadError); ?></div>
                    <?php } ?>

                    <div class="table-responsive">
                        <table id="budgetSummaryTable" class="table table-bordered table-striped report-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>Registration No</th>
                                    <th>Tel</th>
                                    <th>Organization</th>
                                    <th>District</th>
                                    <th>Airtime</th>
                                    <th>Transport to/from</th>
                                    <th>Scale</th>
                                    <th>No. of Days</th>
                                    <th>Per Diem Total</th>
                                    <th>Transport Within</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($rows) === 0) { ?>
                                    <tr><td colspan="13">No students are currently allocated to you.</td></tr>
                                <?php } else {
                                    $n = 0;
                                    foreach ($rows as $entry) {
                                        $n++;
                                ?>
                                <tr>
                                    <td><?php echo $n; ?></td>
                                    <td><?php echo htmlspecialchars($entry['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($entry['registration_no']); ?></td>
                                    <td><?php echo htmlspecialchars($entry['tel']); ?></td>
                                    <td><?php echo htmlspecialchars($entry['organization']); ?></td>
                                    <td><?php echo htmlspecialchars($entry['district']); ?></td>
                                    <td><?php echo number_format((int)$entry['airtime']); ?></td>
                                    <td><?php echo $entry['transport_to_from'] > 0 ? number_format((int)$entry['transport_to_from']) : ''; ?></td>
                                    <td><?php echo $entry['scale'] > 0 ? number_format((int)$entry['scale']) : ''; ?></td>
                                    <td><?php echo $entry['days'] > 0 ? (int)$entry['days'] : ''; ?></td>
                                    <td><?php echo $entry['per_diem_total'] > 0 ? number_format((int)$entry['per_diem_total']) : ''; ?></td>
                                    <td><?php echo $entry['transport_within'] > 0 ? number_format((int)$entry['transport_within']) : ''; ?></td>
                                    <td class="total-cell"><?php echo number_format((int)$entry['total']); ?></td>
                                </tr>
                                <?php }
                                } ?>
                            </tbody>
                        </table>
                    </div>

                    <p class="muted-note">
                        Budget assumptions: Airtime UGX <?php echo number_format((int)$rates['airtime']); ?> is per student;
                        transport to/from plus per diem is applied once per district; transport within is applied once for your summary.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'constants/page-scripts.php'; ?>
<script type="text/javascript" src="html/js/plugins/tableexport/tableExport.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jquery.base64.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/html2canvas.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/jspdf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/base64.js"></script>
<script>
(function () {
    var tableSelector = '#budgetSummaryTable';
    document.getElementById('exportExcel').addEventListener('click', function (e) {
        e.preventDefault();
        $(tableSelector).tableExport({type:'excel', escape:'false'});
    });
    document.getElementById('exportPdf').addEventListener('click', function (e) {
        e.preventDefault();
        $(tableSelector).tableExport({type:'pdf', escape:'false'});
    });
    document.getElementById('exportCsv').addEventListener('click', function (e) {
        e.preventDefault();
        $(tableSelector).tableExport({type:'csv', escape:'false'});
    });
})();
</script>
</body>
</html>
