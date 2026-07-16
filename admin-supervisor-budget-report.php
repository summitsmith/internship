<?php
include 'inactivity.php';
include 'dbconfig.php';

if (!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : trim((string)$_SESSION['id']);
$_SESSION['id'] = $id;
if ($id === '') {
    header('Location:index.php');
    exit;
}

$filterSupervisorId = isset($_GET['supervisor']) ? trim((string)$_GET['supervisor']) : '';

function budgetToFloat($value) {
    $raw = str_replace(array(',', ' '), '', trim((string)$value));
    if ($raw === '') {
        return 0;
    }
    return (float)$raw;
}

function budgetSaveRedirectUrl($id, $filterSupervisorId) {
    $url = 'admin-supervisor-budget-report.php?id=' . urlencode((string)$id);
    if ((string)$filterSupervisorId !== '') {
        $url .= '&supervisor=' . urlencode((string)$filterSupervisorId);
    }
    return $url;
}

$rates = array(
    'airtime' => 10000,
    'transport_within' => 150000,
    'transport_kampala' => 80000,
    'transport_upcountry' => 140000,
    'scale' => 120000,
    'days' => 3
);

function budgetDistrictFromLocation($location) {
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

function budgetTransportToFrom($district, $rates) {
    $urban = array('KAMPALA', 'WAKISO', 'MUKONO', 'ENTEBBE');
    return in_array(strtoupper((string)$district), $urban, true) ? (int)$rates['transport_kampala'] : (int)$rates['transport_upcountry'];
}

$budgetTableReady = false;
$createBudgetTableSql = "CREATE TABLE IF NOT EXISTS supervisor_budget_capture (
    budget_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    supervisor_id VARCHAR(100) NOT NULL,
    registration_no VARCHAR(100) NOT NULL,
    student_name VARCHAR(255) DEFAULT '',
    tel VARCHAR(80) DEFAULT '',
    organization VARCHAR(255) DEFAULT '',
    district VARCHAR(120) DEFAULT '',
    airtime DECIMAL(12,2) NOT NULL DEFAULT 0,
    transport_to_from DECIMAL(12,2) NOT NULL DEFAULT 0,
    scale DECIMAL(12,2) NOT NULL DEFAULT 0,
    days INT NOT NULL DEFAULT 0,
    per_diem_total DECIMAL(12,2) NOT NULL DEFAULT 0,
    sda DECIMAL(12,2) NOT NULL DEFAULT 0,
    transport_within DECIMAL(12,2) NOT NULL DEFAULT 0,
    row_total DECIMAL(12,2) NOT NULL DEFAULT 0,
    updated_by VARCHAR(100) DEFAULT '',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (budget_id),
    UNIQUE KEY uniq_supervisor_student (supervisor_id, registration_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $createBudgetTableSql)) {
    $budgetTableReady = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_budget') {
    $filterSupervisorId = isset($_POST['supervisor']) ? trim((string)$_POST['supervisor']) : $filterSupervisorId;

    if (!$budgetTableReady) {
        $_SESSION['msg'] = 'Error saving budget: failed to initialize budget storage table.';
        header('Location: ' . budgetSaveRedirectUrl($id, $filterSupervisorId));
        exit;
    }

    $rows = isset($_POST['rows']) && is_array($_POST['rows']) ? $_POST['rows'] : array();
    $savedCount = 0;

    $saveSql = "INSERT INTO supervisor_budget_capture
        (supervisor_id, registration_no, student_name, tel, organization, district, airtime, transport_to_from, scale, days, per_diem_total, sda, transport_within, row_total, updated_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            student_name = VALUES(student_name),
            tel = VALUES(tel),
            organization = VALUES(organization),
            district = VALUES(district),
            airtime = VALUES(airtime),
            transport_to_from = VALUES(transport_to_from),
            scale = VALUES(scale),
            days = VALUES(days),
            per_diem_total = VALUES(per_diem_total),
            sda = VALUES(sda),
            transport_within = VALUES(transport_within),
            row_total = VALUES(row_total),
            updated_by = VALUES(updated_by)";

    $stmt = mysqli_prepare($conn, $saveSql);
    if (!$stmt) {
        $_SESSION['msg'] = 'Error saving budget: ' . mysqli_error($conn);
        header('Location: ' . budgetSaveRedirectUrl($id, $filterSupervisorId));
        exit;
    }

    $placementStmt = mysqli_prepare(
        $conn,
        "SELECT COALESCE(p.organisationname, ''), COALESCE(p.location, '')
         FROM student s
         LEFT JOIN internplacement p ON p.placement_id = s.placement_id
         WHERE s.student_id = ?
         LIMIT 1"
    );

    $placementStudentId = '';
    $placementOrganization = '';
    $placementLocation = '';
    if ($placementStmt) {
        mysqli_stmt_bind_param($placementStmt, 's', $placementStudentId);
        mysqli_stmt_bind_result($placementStmt, $placementOrganization, $placementLocation);
    }

    foreach ($rows as $row) {
        $supervisorId = isset($row['supervisor_id']) ? trim((string)$row['supervisor_id']) : '';
        $registrationNo = isset($row['registration_no']) ? trim((string)$row['registration_no']) : '';
        if ($supervisorId === '' || $registrationNo === '') {
            continue;
        }

        $studentName = isset($row['student_name']) ? trim((string)$row['student_name']) : '';
        $tel = isset($row['tel']) ? trim((string)$row['tel']) : '';

        // Always resolve organization and district from the student's current placement details.
        $organization = '';
        $district = 'N/A';
        if ($placementStmt) {
            $placementStudentId = $registrationNo;
            if (mysqli_stmt_execute($placementStmt) && mysqli_stmt_fetch($placementStmt)) {
                $organization = trim((string)$placementOrganization);
                $district = budgetDistrictFromLocation((string)$placementLocation);
            }
            mysqli_stmt_free_result($placementStmt);
        }

        $airtime = budgetToFloat(isset($row['airtime']) ? $row['airtime'] : 0);
        $transportToFrom = budgetToFloat(isset($row['transport_to_from']) ? $row['transport_to_from'] : 0);
        $scale = budgetToFloat(isset($row['scale']) ? $row['scale'] : 0);
        $days = (int)budgetToFloat(isset($row['days']) ? $row['days'] : 0);
        $perDiemTotal = $scale * $days;
        $sda = 0;
        $transportWithin = budgetToFloat(isset($row['transport_within']) ? $row['transport_within'] : 0);
        $rowTotal = $airtime + $transportToFrom + $perDiemTotal + $transportWithin;
        $updatedBy = (string)$id;

        mysqli_stmt_bind_param(
            $stmt,
            'ssssssdddidddds',
            $supervisorId,
            $registrationNo,
            $studentName,
            $tel,
            $organization,
            $district,
            $airtime,
            $transportToFrom,
            $scale,
            $days,
            $perDiemTotal,
            $sda,
            $transportWithin,
            $rowTotal,
            $updatedBy
        );

        if (mysqli_stmt_execute($stmt)) {
            $savedCount++;
        }
    }

    if ($placementStmt) {
        mysqli_stmt_close($placementStmt);
    }

    mysqli_stmt_close($stmt);
    $_SESSION['msg'] = 'Budget rows saved: ' . $savedCount;
    header('Location: ' . budgetSaveRedirectUrl($id, $filterSupervisorId));
    exit;
}

$captureMap = array();
if ($budgetTableReady) {
    $captureSql = "SELECT supervisor_id, registration_no, airtime, transport_to_from, scale, days, per_diem_total, transport_within, row_total
                   FROM supervisor_budget_capture";
    if ($filterSupervisorId !== '') {
        $filterSafe = mysqli_real_escape_string($conn, $filterSupervisorId);
        $captureSql .= " WHERE supervisor_id = '" . $filterSafe . "'";
    }

    $captureResult = mysqli_query($conn, $captureSql);
    if ($captureResult) {
        while ($cap = mysqli_fetch_assoc($captureResult)) {
            $key = (string)$cap['supervisor_id'] . '|' . (string)$cap['registration_no'];
            $captureMap[$key] = $cap;
        }
    }
}

$supervisorSql = "SELECT univ_supervisor_id, fname, lname FROM universitysupervisor ORDER BY lname ASC, fname ASC";
$supervisorResult = mysqli_query($conn, $supervisorSql);
$supervisorOptions = array();
if ($supervisorResult) {
    while ($s = mysqli_fetch_assoc($supervisorResult)) {
        $supervisorOptions[] = $s;
    }
}

$whereClause = '';
if ($filterSupervisorId !== '') {
    $filterSafe = mysqli_real_escape_string($conn, $filterSupervisorId);
    $whereClause = " WHERE us.univ_supervisor_id = '".$filterSafe."'";
}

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
        LEFT JOIN internplacement p ON p.placement_id = s.placement_id"
        .$whereClause.
        " ORDER BY us.lname ASC, us.fname ASC, s.student_id ASC";

$result = mysqli_query($conn, $sql);
$loadError = '';
$report = array();
if (!$result) {
    $loadError = mysqli_error($conn);
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        if (empty($row['student_id'])) {
            continue;
        }

        $sid = (string)$row['univ_supervisor_id'];
        $supervisorName = trim(((string)$row['supervisor_fname']).' '.((string)$row['supervisor_lname']));
        if ($supervisorName === '') {
            $supervisorName = $sid;
        }

        if (!isset($report[$sid])) {
            $report[$sid] = array(
                'supervisor_id' => $sid,
                'supervisor_name' => $supervisorName,
                'rows' => array(),
                'district_seen' => array(),
                'student_count' => 0,
                'total' => 0
            );
        }

        $district = budgetDistrictFromLocation((string)$row['location']);
        $districtKey = strtoupper($district);
        $firstDistrictRow = !isset($report[$sid]['district_seen'][$districtKey]);
        if ($firstDistrictRow) {
            $report[$sid]['district_seen'][$districtKey] = true;
        }

        $firstSupervisorRow = ($report[$sid]['student_count'] === 0);

        $airtime = (int)$rates['airtime'];
        $transportToFrom = $firstDistrictRow ? budgetTransportToFrom($district, $rates) : 0;
        $scale = $firstDistrictRow ? (int)$rates['scale'] : 0;
        $days = $firstDistrictRow ? (int)$rates['days'] : 0;
        $perDiemTotal = ($firstDistrictRow ? ($scale * $days) : 0);
        $transportWithin = $firstSupervisorRow ? (int)$rates['transport_within'] : 0;

        $overrideKey = $sid . '|' . (string)$row['student_id'];
        if (isset($captureMap[$overrideKey])) {
            $saved = $captureMap[$overrideKey];
            $airtime = (float)$saved['airtime'];
            $transportToFrom = (float)$saved['transport_to_from'];
            $scale = (float)$saved['scale'];
            $days = (int)$saved['days'];
            $perDiemTotal = (float)$saved['per_diem_total'];
            $transportWithin = (float)$saved['transport_within'];
        }

        $rowTotal = $airtime + $transportToFrom + $perDiemTotal + $transportWithin;
        $report[$sid]['total'] += $rowTotal;
        $report[$sid]['student_count']++;

        $report[$sid]['rows'][] = array(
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
            'total' => $rowTotal
        );
    }
}

$totalSupervisors = count($report);
$totalStudents = 0;
$grandTotal = 0;
foreach ($report as $group) {
    $totalStudents += (int)$group['student_count'];
    $grandTotal += (int)$group['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>University Supervisor Budget Report</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
    <link rel="stylesheet" type="text/css" href="css/dashboard-modern.css?v=20260515a"/>
    <style>
        .budget-report-wrap { padding-top: 88px; }
        .summary-grid { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-bottom: 16px; }
        .summary-card { background: #ffffff; border: 1px solid #e1e5eb; border-radius: 8px; padding: 12px 14px; }
        .summary-label { font-size: 12px; color: #6b7e99; text-transform: uppercase; letter-spacing: 0.3px; }
        .summary-value { font-size: 24px; font-weight: 700; color: #1a2332; line-height: 1.2; margin-top: 4px; }
        .report-table th, .report-table td { white-space: nowrap; }
        .report-table .total-cell { font-weight: 700; color: #0d4f75; }
        .muted-note { color: #6b7e99; font-size: 12px; margin-top: 10px; }
        .filter-row { display: flex; gap: 8px; align-items: center; margin-bottom: 12px; flex-wrap: wrap; }
        .budget-editable { cursor: text; min-width: 60px; border-bottom: 1px dashed #adb5bd; transition: background 0.15s; outline: none; }
        .budget-editable:focus { background: #fffde7; border-bottom: 2px solid #f0a500; }
        .budget-editable.saved-flash { background: #d4edda !important; }
        .budget-editable-hint { font-size: 11px; color: #6b7e99; margin-top: 6px; }
        td[data-role="row-total"] { font-weight: 700; color: #0d4f75; }
        .budget-input { min-width: 124px; }
        .budget-input-airtime { min-width: 140px; }
        .budget-input-days { min-width: 76px; }
    </style>
</head>
<body>
<div class="page-container">
    <div class="page-sidebar">
        <?php include 'constants/admin.php'; ?>
    </div>

    <div class="page-content">
        <?php include 'constants/topbar.php'; ?>

        <ul class="breadcrumb">
            <li><a href="adminhome-modern.php?id=<?php echo urlencode($id); ?>">Home</a></li>
            <li class="active">Supervisor Budget Report</li>
        </ul>

        <div class="page-content-wrap budget-report-wrap">
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-label">Supervisors</div>
                    <div class="summary-value"><?php echo number_format($totalSupervisors); ?></div>
                </div>
                <div class="summary-card">
                    <div class="summary-label">Students Listed</div>
                    <div class="summary-value"><?php echo number_format($totalStudents); ?></div>
                </div>
                <div class="summary-card">
                    <div class="summary-label">Estimated Grand Total (UGX)</div>
                    <div class="summary-value" id="summaryGrandTotal"><?php echo number_format($grandTotal); ?></div>
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><strong>University Supervisor Budget Report</strong></h3>
                    <div class="pull-right export-actions">
                        <button class="btn btn-default" id="exportBudgetExcel" type="button"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                        <button class="btn btn-danger" id="exportBudgetPdf" type="button"><i class="fa fa-file-pdf-o"></i> Export PDF</button>
                        <button class="btn btn-info" id="exportBudgetCsv" type="button"><i class="fa fa-file-text-o"></i> Export CSV</button>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (isset($_SESSION['msg']) && $_SESSION['msg'] !== ''): ?>
                        <?php $msgClass = (stripos((string)$_SESSION['msg'], 'Error') === 0) ? 'danger' : 'success'; ?>
                        <div class="alert alert-<?php echo $msgClass; ?> alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <?php echo htmlspecialchars((string)$_SESSION['msg']); ?>
                        </div>
                        <?php unset($_SESSION['msg']); ?>
                    <?php endif; ?>

                    <form method="get" class="filter-row">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                        <label for="supervisorFilter"><strong>Filter by Supervisor:</strong></label>
                        <select name="supervisor" id="supervisorFilter" class="form-control" style="width: 320px; max-width: 100%;">
                            <option value="">All supervisors</option>
                            <?php foreach ($supervisorOptions as $opt):
                                $optId = (string)$opt['univ_supervisor_id'];
                                $optName = trim(((string)$opt['fname']).' '.((string)$opt['lname']));
                                if ($optName === '') { $optName = $optId; }
                            ?>
                                <option value="<?php echo htmlspecialchars($optId); ?>" <?php echo ($filterSupervisorId === $optId) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($optName.' ('.$optId.')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-primary" type="submit">Apply</button>
                    </form>

                    <?php if ($loadError !== '') { ?>
                        <div class="alert alert-danger">Failed to load report: <?php echo htmlspecialchars($loadError); ?></div>
                    <?php } ?>

                    <form method="post" action="admin-supervisor-budget-report.php?id=<?php echo urlencode($id); ?><?php echo ($filterSupervisorId !== '') ? '&supervisor='.urlencode($filterSupervisorId) : ''; ?>">
                        <input type="hidden" name="action" value="save_budget">
                        <input type="hidden" name="supervisor" value="<?php echo htmlspecialchars($filterSupervisorId); ?>">

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped report-table" id="budgetReportTable">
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
                                    <th>Supervisor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $serial = 0;
                                foreach ($report as $group):
                                    $rowspan = count($group['rows']);
                                    foreach ($group['rows'] as $index => $entry):
                                        $serial++;
                                ?>
                                <tr data-serial="<?php echo $serial; ?>" data-supervisor="<?php echo htmlspecialchars($group['supervisor_id']); ?>">
                                    <td><?php echo $serial; ?></td>
                                    <td><?php echo htmlspecialchars($entry['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($entry['registration_no']); ?></td>
                                    <td><?php echo htmlspecialchars($entry['tel']); ?></td>
                                    <td><?php echo htmlspecialchars($entry['organization']); ?></td>
                                    <td><?php echo htmlspecialchars($entry['district']); ?></td>
                                    <td>
                                        <input type="number" min="0" step="1" class="form-control input-sm budget-input budget-input-airtime" data-field="airtime" name="rows[<?php echo $serial; ?>][airtime]" value="<?php echo (float)$entry['airtime']; ?>">
                                    </td>
                                    <td>
                                        <input type="number" min="0" step="1" class="form-control input-sm budget-input" data-field="transport_to_from" name="rows[<?php echo $serial; ?>][transport_to_from]" value="<?php echo (float)$entry['transport_to_from']; ?>">
                                    </td>
                                    <td>
                                        <input type="number" min="0" step="1" class="form-control input-sm budget-input" data-field="scale" name="rows[<?php echo $serial; ?>][scale]" value="<?php echo (float)$entry['scale']; ?>">
                                    </td>
                                    <td>
                                        <input type="number" min="0" step="1" class="form-control input-sm budget-input budget-input-days" data-field="days" name="rows[<?php echo $serial; ?>][days]" value="<?php echo (int)$entry['days']; ?>">
                                    </td>
                                    <td data-role="per-diem"><?php echo number_format((float)$entry['per_diem_total'], 0); ?></td>
                                    <td>
                                        <input type="number" min="0" step="1" class="form-control input-sm budget-input" data-field="transport_within" name="rows[<?php echo $serial; ?>][transport_within]" value="<?php echo (float)$entry['transport_within']; ?>">
                                    </td>
                                    <td data-role="row-total"><?php echo number_format((float)$entry['total'], 0); ?></td>
                                    <input type="hidden" name="rows[<?php echo $serial; ?>][supervisor_id]" value="<?php echo htmlspecialchars($group['supervisor_id']); ?>">
                                    <input type="hidden" name="rows[<?php echo $serial; ?>][registration_no]" value="<?php echo htmlspecialchars($entry['registration_no']); ?>">
                                    <input type="hidden" name="rows[<?php echo $serial; ?>][student_name]" value="<?php echo htmlspecialchars($entry['student_name']); ?>">
                                    <input type="hidden" name="rows[<?php echo $serial; ?>][tel]" value="<?php echo htmlspecialchars($entry['tel']); ?>">
                                    <?php if ($index === 0): ?>
                                        <td rowspan="<?php echo $rowspan; ?>" style="vertical-align: middle; font-weight: 700;" data-role="supervisor-total-cell" data-supervisor-id="<?php echo htmlspecialchars($group['supervisor_id']); ?>">
                                            <?php echo htmlspecialchars($group['supervisor_name']); ?><br>
                                            <small><?php echo htmlspecialchars($group['supervisor_id']); ?></small><br>
                                            <span class="label label-info" data-role="supervisor-total-label">UGX <?php echo number_format((int)$group['total']); ?></span>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                                <?php
                                    endforeach;
                                endforeach;

                                if ($serial === 0):
                                ?>
                                <tr>
                                    <td colspan="14">No supervised students found for the selected filter.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                            </table>
                        </div>

                        <div style="margin-top: 12px; display: flex; justify-content: flex-end;">
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save Budget Capture</button>
                        </div>
                    </form>

                    <p class="muted-note">
                        Budget assumptions: Airtime UGX <?php echo number_format((int)$rates['airtime']); ?> is per student;
                        transport to/from plus per diem is applied once per district; transport within is applied once per supervisor.
                    </p>
                    <p class="budget-editable-hint"><i class="fa fa-info-circle"></i> Edit any amount and click Save Budget Capture. Values are stored and reused on reload/export.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/tableExport.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jquery.base64.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/html2canvas.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/jspdf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/base64.js"></script>
<script>
$(function () {
    function asNumber(value) {
        var n = parseFloat(String(value || '').replace(/,/g, ''));
        return isNaN(n) ? 0 : n;
    }

    function formatMoney(value) {
        return Math.round(value).toLocaleString();
    }

    function recalculateRow($row) {
        var airtime = asNumber($row.find('input[data-field="airtime"]').val());
        var transportToFrom = asNumber($row.find('input[data-field="transport_to_from"]').val());
        var scale = asNumber($row.find('input[data-field="scale"]').val());
        var days = asNumber($row.find('input[data-field="days"]').val());
        var transportWithin = asNumber($row.find('input[data-field="transport_within"]').val());

        var perDiem = scale * days;
        var total = airtime + transportToFrom + perDiem + transportWithin;

        $row.find('td[data-role="per-diem"]').text(formatMoney(perDiem));
        $row.find('td[data-role="row-total"]').text(formatMoney(total));

        return total;
    }

    function recalculateSupervisorTotals() {
        var supervisorTotals = {};
        var grand = 0;

        $('#budgetReportTable tbody tr[data-supervisor]').each(function () {
            var $row = $(this);
            var total = recalculateRow($row);
            var sid = String($row.data('supervisor') || '');
            if (!supervisorTotals[sid]) {
                supervisorTotals[sid] = 0;
            }
            supervisorTotals[sid] += total;
            grand += total;
        });

        $('[data-role="supervisor-total-cell"]').each(function () {
            var sid = String($(this).data('supervisor-id') || '');
            var value = supervisorTotals[sid] || 0;
            $(this).find('[data-role="supervisor-total-label"]').text('UGX ' + formatMoney(value));
        });

        $('#summaryGrandTotal').text(formatMoney(grand));
    }

    $('#budgetReportTable').on('input change', 'input.budget-input', function () {
        recalculateSupervisorTotals();
    });

    recalculateSupervisorTotals();

    $('#exportBudgetExcel').on('click', function () {
        $('#budgetReportTable').tableExport({ type: 'excel', escape: false, tableName: 'supervisor_budget_report' });
    });
    $('#exportBudgetPdf').on('click', function () {
        $('#budgetReportTable').tableExport({ type: 'pdf', escape: false, tableName: 'supervisor_budget_report' });
    });
    $('#exportBudgetCsv').on('click', function () {
        $('#budgetReportTable').tableExport({ type: 'csv', escape: false, tableName: 'supervisor_budget_report' });
    });
});
</script>
</body>
</html>
