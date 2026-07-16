<?php
include 'inactivity.php';
include 'dbconfig.php';

if (!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

$id = isset($_GET['id']) ? trim($_GET['id']) : trim($_SESSION['id']);
$_SESSION['id'] = $id;
if ($id === '') {
    header('Location:index.php');
    exit;
}

$placements = array();
$loadError = '';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `placement_geolocation` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `placement_id` VARCHAR(30) NOT NULL,
    `latitude` DECIMAL(10,7) NOT NULL,
    `longitude` DECIMAL(10,7) NOT NULL,
    `picked_address` VARCHAR(500) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_placement_geolocation_placement` (`placement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$sql = "SELECT
            p.placement_id,
            p.organisationname,
            p.tel AS placement_tel,
            p.email AS placement_email,
            p.location,
            pg.latitude,
            pg.longitude,
            pg.picked_address,
            COUNT(DISTINCT s.student_id) AS student_count,
            GROUP_CONCAT(DISTINCT CONCAT(TRIM(COALESCE(s.fname,'')), ' ', TRIM(COALESCE(s.lname,'')), ' (', s.student_id, ')') ORDER BY s.student_id SEPARATOR '||') AS student_names,
            GROUP_CONCAT(DISTINCT CONCAT(TRIM(COALESCE(f.fname,'')), ' ', TRIM(COALESCE(f.lname,''))) SEPARATOR '||') AS supervisor_names,
            GROUP_CONCAT(DISTINCT COALESCE(f.tel, '') SEPARATOR '||') AS supervisor_phones,
            GROUP_CONCAT(DISTINCT COALESCE(f.email, '') SEPARATOR '||') AS supervisor_emails
        FROM internplacement p
        LEFT JOIN placement_geolocation pg ON pg.placement_id = p.placement_id
        LEFT JOIN student s ON s.placement_id = p.placement_id
        LEFT JOIN fieldsupervisor f ON f.placement_id = p.placement_id
        GROUP BY p.placement_id, p.organisationname, p.tel, p.email, p.location, pg.latitude, pg.longitude, pg.picked_address
        ORDER BY student_count DESC, p.organisationname ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    $loadError = mysqli_error($conn);
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $students = array();
        if (!empty($row['student_names'])) {
            $students = array_values(array_filter(array_map('trim', explode('||', $row['student_names']))));
        }

        $supervisorNames = array();
        if (!empty($row['supervisor_names'])) {
            $supervisorNames = array_values(array_filter(array_map('trim', explode('||', $row['supervisor_names']))));
        }

        $supervisorPhones = array();
        if (!empty($row['supervisor_phones'])) {
            $supervisorPhones = array_values(array_map('trim', explode('||', $row['supervisor_phones'])));
        }

        $supervisorEmails = array();
        if (!empty($row['supervisor_emails'])) {
            $supervisorEmails = array_values(array_map('trim', explode('||', $row['supervisor_emails'])));
        }

        $supervisors = array();
        $maxSupervisors = max(count($supervisorNames), count($supervisorPhones), count($supervisorEmails));
        for ($i = 0; $i < $maxSupervisors; $i++) {
            $name = isset($supervisorNames[$i]) ? $supervisorNames[$i] : '';
            $phone = isset($supervisorPhones[$i]) ? $supervisorPhones[$i] : '';
            $email = isset($supervisorEmails[$i]) ? $supervisorEmails[$i] : '';

            if ($name === '' && $phone === '' && $email === '') {
                continue;
            }

            $supervisors[] = array(
                'name' => $name !== '' ? $name : 'Field Supervisor',
                'phone' => $phone,
                'email' => $email
            );
        }

        $placements[] = array(
            'placement_id' => (string) $row['placement_id'],
            'organisationname' => (string) $row['organisationname'],
            'placement_tel' => (string) $row['placement_tel'],
            'placement_email' => (string) $row['placement_email'],
            'location' => (string) $row['location'],
            'latitude' => isset($row['latitude']) ? (string) $row['latitude'] : '',
            'longitude' => isset($row['longitude']) ? (string) $row['longitude'] : '',
            'picked_address' => isset($row['picked_address']) ? (string) $row['picked_address'] : '',
            'student_count' => (int) $row['student_count'],
            'students' => $students,
            'supervisors' => $supervisors
        );
    }
}

$placementsJson = json_encode($placements, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
if ($placementsJson === false) {
    $placementsJson = '[]';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Placements Dashboard</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
    <link rel="stylesheet" type="text/css" href="css/dashboard-modern.css?v=20260515a"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        .placements-dashboard-wrap {
            padding-top: 88px;
        }

        .placements-summary-grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            margin-bottom: 16px;
        }

        .placements-summary-card {
            background: #ffffff;
            border: 1px solid #e1e5eb;
            border-radius: 8px;
            padding: 12px 14px;
        }

        .placements-summary-label {
            font-size: 12px;
            color: #6b7e99;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .placements-summary-value {
            font-size: 24px;
            font-weight: 700;
            color: #1a2332;
            line-height: 1.2;
            margin-top: 4px;
        }

        #placementsMap {
            width: 100%;
            min-height: 420px;
            border-radius: 8px;
            border: 1px solid #dce1e8;
            background: #f8fafc;
        }

        .placement-students-list,
        .placement-supervisor-list {
            margin: 0;
            padding-left: 16px;
        }

        .placement-students-list li,
        .placement-supervisor-list li {
            margin-bottom: 4px;
        }

        .export-actions .btn {
            margin-left: 8px;
        }

        .leaflet-popup-content {
            line-height: 1.45;
        }

        .map-note {
            color: #6b7e99;
            font-size: 12px;
            margin-top: 8px;
        }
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
            <li class="active">Placements Dashboard</li>
        </ul>

        <div class="page-content-wrap placements-dashboard-wrap">
            <?php
                $totalPlacements = count($placements);
                $totalStudentsPlaced = 0;
                $largestPlacementStudents = 0;
                foreach ($placements as $placementItem) {
                    $totalStudentsPlaced += (int) $placementItem['student_count'];
                    if ((int) $placementItem['student_count'] > $largestPlacementStudents) {
                        $largestPlacementStudents = (int) $placementItem['student_count'];
                    }
                }
            ?>

            <div class="placements-summary-grid">
                <div class="placements-summary-card">
                    <div class="placements-summary-label">Placements</div>
                    <div class="placements-summary-value"><?php echo $totalPlacements; ?></div>
                </div>
                <div class="placements-summary-card">
                    <div class="placements-summary-label">Placed Students</div>
                    <div class="placements-summary-value"><?php echo $totalStudentsPlaced; ?></div>
                </div>
                <div class="placements-summary-card">
                    <div class="placements-summary-label">Largest Placement Size</div>
                    <div class="placements-summary-value"><?php echo $largestPlacementStudents; ?></div>
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><strong>Placement Map</strong></h3>
                </div>
                <div class="panel-body">
                    <div id="placementsMap"></div>
                    <p class="map-note">The map uses saved coordinates from student map picks first, then geocodes text location only where coordinates are missing.</p>
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><strong>Placements, Contacts and Supervisors</strong></h3>
                    <div class="pull-right export-actions">
                        <button class="btn btn-default" id="exportExcel" type="button"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                        <button class="btn btn-danger" id="exportPdf" type="button"><i class="fa fa-file-pdf-o"></i> Export PDF</button>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if ($loadError !== '') { ?>
                        <div class="alert alert-danger">Failed to load placement data: <?php echo htmlspecialchars($loadError); ?></div>
                    <?php } ?>

                    <table id="placementsTable" class="table table-striped table-bordered datatable">
                        <thead>
                            <tr>
                                <th>Placement ID</th>
                                <th>Organisation</th>
                                <th>Location</th>
                                <th>Placement Contacts</th>
                                <th>Students Count</th>
                                <th>Students</th>
                                <th>Field Supervisors and Contacts</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($placements as $placement) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($placement['placement_id']); ?></td>
                                <td><?php echo htmlspecialchars($placement['organisationname']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars(strip_tags($placement['location']))); ?></td>
                                <td>
                                    <strong>Phone:</strong> <?php echo htmlspecialchars($placement['placement_tel']); ?><br>
                                    <strong>Email:</strong> <?php echo htmlspecialchars($placement['placement_email']); ?>
                                </td>
                                <td style="text-align:center;"><?php echo (int) $placement['student_count']; ?></td>
                                <td>
                                    <?php if (count($placement['students']) > 0) { ?>
                                        <ul class="placement-students-list">
                                            <?php foreach ($placement['students'] as $studentName) { ?>
                                                <li><?php echo htmlspecialchars($studentName); ?></li>
                                            <?php } ?>
                                        </ul>
                                    <?php } else { ?>
                                        <span>No students assigned</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php if (count($placement['supervisors']) > 0) { ?>
                                        <ul class="placement-supervisor-list">
                                            <?php foreach ($placement['supervisors'] as $supervisor) { ?>
                                                <li>
                                                    <strong><?php echo htmlspecialchars($supervisor['name']); ?></strong><br>
                                                    Phone: <?php echo htmlspecialchars($supervisor['phone']); ?><br>
                                                    Email: <?php echo htmlspecialchars($supervisor['email']); ?>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } else { ?>
                                        <span>No field supervisor linked</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>
<script type="text/javascript" src="html/js/plugins/datatables/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/tableExport.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jquery.base64.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/html2canvas.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/jspdf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/base64.js"></script>
<script type="text/javascript" src="html/js/plugins.js"></script>
<script type="text/javascript" src="html/js/actions.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
(function () {
    var placements = <?php echo $placementsJson; ?>;

    function cleanText(value) {
        if (!value) {
            return '';
        }
        return String(value).replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
    }

    function escapeHtml(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function mapSummaryHtml(placement) {
        var students = Array.isArray(placement.students) ? placement.students : [];
        var shownStudents = students.slice(0, 8).map(function (name) {
            return '<li>' + escapeHtml(name) + '</li>';
        }).join('');

        var moreStudents = students.length > 8 ? ('<li>+' + (students.length - 8) + ' more</li>') : '';

        return '' +
            '<div style="min-width:240px;">' +
            '<strong>' + escapeHtml(placement.organisationname) + '</strong><br>' +
            '<span>Placement ID: ' + escapeHtml(placement.placement_id) + '</span><br>' +
            '<span>Students: ' + escapeHtml(placement.student_count) + '</span><br>' +
            '<span>Location: ' + escapeHtml(cleanText(placement.location)) + '</span>' +
            (shownStudents !== '' ? '<hr style="margin:8px 0;"><strong>Students</strong><ul style="padding-left:16px; margin:4px 0;">' + shownStudents + moreStudents + '</ul>' : '') +
            '</div>';
    }

    var map = L.map('placementsMap', { scrollWheelZoom: true }).setView([1.3733, 32.2903], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var bounds = [];
    var geocodeCache = {};

    function parseCoord(value) {
        var num = parseFloat(value);
        return isNaN(num) ? null : num;
    }

    function geocodeQuery(query) {
        if (Object.prototype.hasOwnProperty.call(geocodeCache, query)) {
            return Promise.resolve(geocodeCache[query]);
        }

        var url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(query);
        return fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                var point = null;
                if (Array.isArray(data) && data.length > 0) {
                    point = {
                        lat: parseFloat(data[0].lat),
                        lng: parseFloat(data[0].lon)
                    };
                }
                geocodeCache[query] = point;
                return point;
            })
            .catch(function () {
                geocodeCache[query] = null;
                return null;
            });
    }

    function resolvePlacementCoords(placement) {
        var storedLat = parseCoord(placement.latitude);
        var storedLng = parseCoord(placement.longitude);
        if (storedLat !== null && storedLng !== null && storedLat >= -90 && storedLat <= 90 && storedLng >= -180 && storedLng <= 180) {
            return Promise.resolve({
                lat: storedLat,
                lng: storedLng,
                fromGeocode: false
            });
        }

        var organisation = cleanText(placement.organisationname);
        var location = cleanText(placement.location);
        var pickedAddress = cleanText(placement.picked_address);

        var queries = [];
        if (pickedAddress !== '') {
            queries.push(pickedAddress + ', Uganda');
        }
        if (organisation !== '' && location !== '') {
            queries.push(organisation + ', ' + location + ', Uganda');
        }
        if (location !== '') {
            queries.push(location + ', Uganda');
        }
        if (organisation !== '') {
            queries.push(organisation + ', Uganda');
        }

        var index = 0;
        function next() {
            if (index >= queries.length) {
                return Promise.resolve(null);
            }
            var query = queries[index++];
            return geocodeQuery(query).then(function (point) {
                if (point) {
                    return {
                        lat: point.lat,
                        lng: point.lng,
                        fromGeocode: true
                    };
                }
                return next();
            });
        }

        return next();
    }

    function delay(ms) {
        return new Promise(function (resolve) {
            setTimeout(resolve, ms);
        });
    }

    function plotPlacementsSequentially() {
        var sequence = Promise.resolve();

        placements.forEach(function (placement) {
            sequence = sequence.then(function () {
                return resolvePlacementCoords(placement).then(function (point) {
                    if (point) {
                        var marker = L.marker([point.lat, point.lng]).addTo(map);
                        var popupHtml = mapSummaryHtml(placement);
                        marker.bindPopup(popupHtml);
                        marker.bindTooltip(placement.organisationname + ' (' + placement.student_count + ' students)');
                        bounds.push([point.lat, point.lng]);
                    }
                }).then(function () {
                    if (placement.latitude && placement.longitude) {
                        return delay(80);
                    }
                    return delay(1100);
                });
            });
        });

        sequence.finally(function () {
            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [30, 30] });
            }
        });
    }

    plotPlacementsSequentially();

    $('#exportExcel').on('click', function () {
        $('#placementsTable').tableExport({
            type: 'excel',
            escape: false,
            tableName: 'placements_and_contacts'
        });
    });

    $('#exportPdf').on('click', function () {
        $('#placementsTable').tableExport({
            type: 'pdf',
            escape: false,
            tableName: 'placements_and_contacts'
        });
    });
})();
</script>
</body>
</html>
