<?php
require_once(__DIR__ . '/../constants/session-init.php');
include(__DIR__ . '/../dbconfig.php');
require_once(__DIR__ . '/../constants/account-setup-email.php');
require_once(__DIR__ . '/../constants/system-popup-response.php');

function importRedirect($adminId, $message, $isError = false) {
    $safeTarget = '../adminregistration.php?id=' . rawurlencode((string)$adminId);
    $prefix = $isError ? 'Import failed: ' : 'Import complete: ';
    $tone = $isError ? 'danger' : 'success';
    umuRenderSystemPopupResponse($prefix . $message, $safeTarget, 'Student Import', 'Continue', $tone);
}

function cellRefToIndex($cellRef) {
    $letters = preg_replace('/[^A-Z]/', '', strtoupper((string)$cellRef));
    $index = 0;

    for ($i = 0; $i < strlen($letters); $i++) {
        $index = ($index * 26) + (ord($letters[$i]) - 64);
    }

    return max(0, $index - 1);
}

function zipParseCentralDirectory($zipPath) {
    $bin = @file_get_contents($zipPath);
    if ($bin === false || strlen($bin) < 22) {
        return array();
    }

    $eocdSig = "\x50\x4b\x05\x06";
    $eocdPos = strrpos($bin, $eocdSig);
    if ($eocdPos === false) {
        return array();
    }

    $eocd = @unpack('vdisk/vdiskStart/ventriesDisk/ventries/VcdSize/VcdOffset/vcommentLen', substr($bin, $eocdPos + 4, 18));
    if (!is_array($eocd) || !isset($eocd['entries']) || !isset($eocd['cdOffset'])) {
        return array();
    }

    $entries = array();
    $offset = (int)$eocd['cdOffset'];
    $total = (int)$eocd['entries'];

    for ($i = 0; $i < $total; $i++) {
        if (substr($bin, $offset, 4) !== "\x50\x4b\x01\x02") {
            break;
        }

        $header = @unpack(
            'vversionMade/vversionNeed/vflags/vmethod/vtime/vdate/Vcrc/VcompSize/VuncompSize/vnameLen/vextraLen/vcommentLen/vdisk/vintAttr/VextAttr/VlocalOffset',
            substr($bin, $offset + 4, 42)
        );
        if (!is_array($header)) {
            break;
        }

        $nameStart = $offset + 46;
        $nameLen = (int)$header['nameLen'];
        $extraLen = (int)$header['extraLen'];
        $commentLen = (int)$header['commentLen'];
        $name = substr($bin, $nameStart, $nameLen);

        $entries[$name] = array(
            'method' => (int)$header['method'],
            'compSize' => (int)$header['compSize'],
            'uncompSize' => (int)$header['uncompSize'],
            'localOffset' => (int)$header['localOffset']
        );

        $offset = $nameStart + $nameLen + $extraLen + $commentLen;
    }

    return array('entries' => $entries, 'bin' => $bin);
}

function zipReadEntryData($zipPath, $entryName, $zipCache = null) {
    if (class_exists('ZipArchive')) {
        $zip = new ZipArchive();
        if ($zip->open($zipPath) === true) {
            $data = $zip->getFromName($entryName);
            $zip->close();
            return $data === false ? null : $data;
        }
    }

    if (!is_array($zipCache) || !isset($zipCache['entries']) || !isset($zipCache['bin'])) {
        $zipCache = zipParseCentralDirectory($zipPath);
    }
    if (!is_array($zipCache) || !isset($zipCache['entries'][$entryName])) {
        return null;
    }

    $bin = $zipCache['bin'];
    $meta = $zipCache['entries'][$entryName];
    $localOffset = (int)$meta['localOffset'];
    if (substr($bin, $localOffset, 4) !== "\x50\x4b\x03\x04") {
        return null;
    }

    $local = @unpack('vversion/vflags/vmethod/vtime/vdate/Vcrc/VcompSize/VuncompSize/vnameLen/vextraLen', substr($bin, $localOffset + 4, 26));
    if (!is_array($local)) {
        return null;
    }

    $dataStart = $localOffset + 30 + (int)$local['nameLen'] + (int)$local['extraLen'];
    $compSize = (int)$meta['compSize'];
    $compressed = substr($bin, $dataStart, $compSize);
    $method = (int)$meta['method'];

    if ($method === 0) {
        return $compressed;
    }
    if ($method === 8) {
        $inflated = @gzinflate($compressed);
        if ($inflated !== false) {
            return $inflated;
        }
    }

    return null;
}

function zipListEntryNames($zipPath, $zipCache = null) {
    if (class_exists('ZipArchive')) {
        $zip = new ZipArchive();
        if ($zip->open($zipPath) === true) {
            $names = array();
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $names[] = (string)$zip->getNameIndex($i);
            }
            $zip->close();
            return $names;
        }
    }

    if (!is_array($zipCache) || !isset($zipCache['entries'])) {
        $zipCache = zipParseCentralDirectory($zipPath);
    }
    if (!is_array($zipCache) || !isset($zipCache['entries'])) {
        return array();
    }

    return array_keys($zipCache['entries']);
}

function parseXlsxRows($filePath) {
    $zipCache = zipParseCentralDirectory($filePath);
    if (!class_exists('ZipArchive') && empty($zipCache)) {
        return array();
    }

    $sharedStrings = array();
    $sharedXml = zipReadEntryData($filePath, 'xl/sharedStrings.xml', $zipCache);
    if ($sharedXml !== null) {
        $sharedDoc = @simplexml_load_string($sharedXml);
        if ($sharedDoc !== false) {
            $siNodes = $sharedDoc->xpath('//*[local-name()="si"]');
            if (is_array($siNodes)) {
                foreach ($siNodes as $si) {
                    $text = '';
                    $textNodes = $si->xpath('.//*[local-name()="t"]');
                    if (is_array($textNodes)) {
                        foreach ($textNodes as $tNode) {
                            $text .= (string)$tNode;
                        }
                    }
                    $sharedStrings[] = $text;
                }
            }
        }
    }

    $sheetXml = zipReadEntryData($filePath, 'xl/worksheets/sheet1.xml', $zipCache);
    if ($sheetXml === null) {
        $sheetFiles = array();
        $entryNames = zipListEntryNames($filePath, $zipCache);
        foreach ($entryNames as $name) {
            if (preg_match('/^xl\/worksheets\/sheet\d+\.xml$/', (string)$name)) {
                $sheetFiles[] = (string)$name;
            }
        }

        if (!empty($sheetFiles)) {
            natsort($sheetFiles);
            $sheetFiles = array_values($sheetFiles);
            $sheetXml = zipReadEntryData($filePath, $sheetFiles[0], $zipCache);
        }
    }

    if ($sheetXml === null) {
        return array();
    }

    $sheetDoc = @simplexml_load_string($sheetXml);
    if ($sheetDoc === false) {
        return array();
    }

    $rows = array();
    $rowNodes = $sheetDoc->xpath('//*[local-name()="sheetData"]/*[local-name()="row"]');
    if (!is_array($rowNodes)) {
        return array();
    }

    foreach ($rowNodes as $rowNode) {
        $row = array();
        $cellNodes = $rowNode->xpath('./*[local-name()="c"]');
        if (!is_array($cellNodes)) {
            $rows[] = $row;
            continue;
        }

        foreach ($cellNodes as $cell) {
            $attrs = $cell->attributes();
            $ref = isset($attrs['r']) ? (string)$attrs['r'] : '';
            $index = cellRefToIndex($ref);
            $type = isset($attrs['t']) ? (string)$attrs['t'] : '';
            $value = '';

            if ($type === 's') {
                $vNodes = $cell->xpath('./*[local-name()="v"]');
                if (is_array($vNodes) && isset($vNodes[0])) {
                    $sharedIndex = (int)((string)$vNodes[0]);
                    $value = isset($sharedStrings[$sharedIndex]) ? $sharedStrings[$sharedIndex] : '';
                }
            } elseif ($type === 'inlineStr') {
                $textNodes = $cell->xpath('.//*[local-name()="t"]');
                if (is_array($textNodes)) {
                    foreach ($textNodes as $tNode) {
                        $value .= (string)$tNode;
                    }
                }
            } else {
                $vNodes = $cell->xpath('./*[local-name()="v"]');
                if (is_array($vNodes) && isset($vNodes[0])) {
                    $value = (string)$vNodes[0];
                }
            }

            $row[$index] = trim($value);
        }

        if (!empty($row)) {
            ksort($row);
        }
        $rows[] = $row;
    }

    return $rows;
}

function parseCsvRows($filePath) {
    $rows = array();
    $handle = @fopen($filePath, 'r');
    if ($handle === false) {
        return $rows;
    }

    while (($data = fgetcsv($handle, 0, ',')) !== false) {
        $row = array();
        foreach ($data as $idx => $value) {
            $row[$idx] = trim((string)$value);
        }
        $rows[] = $row;
    }

    fclose($handle);
    return $rows;
}

function normalizeHeader($value) {
    $value = strtolower(trim((string)$value));
    $value = preg_replace('/[^a-z0-9]+/', ' ', $value);
    return trim((string)$value);
}

function detectHeaderMap($firstRow) {
    $aliases = array(
        'regno' => array('registration number', 'reg no', 'reg number', 'regno', 'student id', 'registration no'),
        'fname' => array('first name', 'firstname', 'given name'),
        'lname' => array('last name', 'lastname', 'surname', 'family name'),
        'course' => array('course', 'course or program', 'program', 'programme'),
        'tel' => array('telephone number', 'telephone', 'phone', 'mobile', 'telephone no'),
        'email' => array('email', 'email address', 'e mail')
    );

    $map = array();
    foreach ($firstRow as $index => $rawHeader) {
        $header = normalizeHeader($rawHeader);
        foreach ($aliases as $field => $fieldAliases) {
            if (in_array($header, $fieldAliases, true)) {
                $map[$field] = (int)$index;
                break;
            }
        }
    }

    if (count($map) >= 4 && isset($map['regno']) && isset($map['email'])) {
        return $map;
    }

    return array();
}

$adminId = isset($_GET['id']) ? trim((string)$_GET['id']) : (isset($_SESSION['id']) ? trim((string)$_SESSION['id']) : '');
if ($adminId === '') {
    header('Location: ../index.php');
    exit;
}

if (!isset($_FILES['file']) || !is_array($_FILES['file'])) {
    importRedirect($adminId, 'No file was uploaded.', true);
}

if (!isset($_FILES['file']['error']) || (int)$_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    importRedirect($adminId, 'Upload failed. Please choose the Excel file again.', true);
}

$tmpPath = (string)$_FILES['file']['tmp_name'];
$originalName = isset($_FILES['file']['name']) ? (string)$_FILES['file']['name'] : '';
$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if ($ext !== 'xlsx' && $ext !== 'csv') {
    importRedirect($adminId, 'Unsupported file type. Please upload .xlsx or .csv.', true);
}

$rows = array();
if ($ext === 'xlsx') {
    $rows = parseXlsxRows($tmpPath);
    if (empty($rows)) {
        importRedirect($adminId, 'Could not read the Excel file. Make sure it is a valid .xlsx workbook.', true);
    }
} else {
    $rows = parseCsvRows($tmpPath);
    if (empty($rows)) {
        importRedirect($adminId, 'Could not read the CSV file.', true);
    }
}

$headerMap = detectHeaderMap($rows[0]);
$startIndex = empty($headerMap) ? 0 : 1;

if (empty($headerMap)) {
    $headerMap = array(
        'regno' => 0,
        'fname' => 1,
        'lname' => 2,
        'course' => 3,
        'tel' => 4,
        'email' => 5
    );
}

$inserted = 0;
$skipped = 0;
$errors = array();
$emailFailed = 0;

for ($i = $startIndex; $i < count($rows); $i++) {
    $row = $rows[$i];

    $regno = isset($row[$headerMap['regno']]) ? trim((string)$row[$headerMap['regno']]) : '';
    $fname = isset($row[$headerMap['fname']]) ? trim((string)$row[$headerMap['fname']]) : '';
    $lname = isset($row[$headerMap['lname']]) ? trim((string)$row[$headerMap['lname']]) : '';
    $course = isset($row[$headerMap['course']]) ? trim((string)$row[$headerMap['course']]) : '';
    $tel = isset($row[$headerMap['tel']]) ? trim((string)$row[$headerMap['tel']]) : '';
    $email = isset($row[$headerMap['email']]) ? trim((string)$row[$headerMap['email']]) : '';

    if ($regno === '' && $fname === '' && $lname === '' && $course === '' && $tel === '' && $email === '') {
        continue;
    }

    if ($regno === '' || $fname === '' || $lname === '' || $course === '' || $email === '') {
        $skipped++;
        $errors[] = 'Row ' . ($i + 1) . ': missing required values.';
        continue;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $skipped++;
        $errors[] = 'Row ' . ($i + 1) . ': invalid email address.';
        continue;
    }

    $regnoSafe = mysqli_real_escape_string($conn, $regno);
    $emailSafe = mysqli_real_escape_string($conn, $email);
    $fnameSafe = mysqli_real_escape_string($conn, $fname);
    $lnameSafe = mysqli_real_escape_string($conn, $lname);
    $courseSafe = mysqli_real_escape_string($conn, $course);
    $telSafe = mysqli_real_escape_string($conn, $tel);

    $duplicateError = '';
    if (!umuEnsureUniqueUserEmail($conn, $email, $duplicateError)) {
        $skipped++;
        $errors[] = 'Row ' . ($i + 1) . ': ' . $duplicateError;
        continue;
    }

    $existsSql = "SELECT 1 FROM user WHERE user_id = '$regnoSafe' LIMIT 1";
    $existsRes = mysqli_query($conn, $existsSql);
    if ($existsRes && mysqli_num_rows($existsRes) > 0) {
        $skipped++;
        $errors[] = 'Row ' . ($i + 1) . ': student ID already exists.';
        continue;
    }

    $password = 'changeme';
    $designation = 'student';
    $designationSafe = mysqli_real_escape_string($conn, $designation);

    $insertUser = "INSERT INTO user (user_id, username, password, designation) VALUES ('$regnoSafe', '$emailSafe', '$password', '$designationSafe')";
    if (!mysqli_query($conn, $insertUser)) {
        $skipped++;
        $errors[] = 'Row ' . ($i + 1) . ': failed to save user account.';
        continue;
    }

    $insertStudent = "INSERT INTO student (student_id, fname, lname, course, tel, email, campus) VALUES ('$regnoSafe', '$fnameSafe', '$lnameSafe', '$courseSafe', '$telSafe', '$emailSafe', '')";
    if (!mysqli_query($conn, $insertStudent)) {
        mysqli_query($conn, "DELETE FROM user WHERE user_id = '$regnoSafe'");
        $skipped++;
        $errors[] = 'Row ' . ($i + 1) . ': failed to save student profile.';
        continue;
    }

    $setupMailError = '';
    if (!umuSendAccountSetupEmail($conn, $regno, $email, $fname.' '.$lname, 'Student', $setupMailError)) {
        $emailFailed++;
        $errors[] = 'Row ' . ($i + 1) . ': password setup email was not sent.';
    }

    $inserted++;
}

$summary = 'Inserted ' . $inserted . ' student(s).';
if ($skipped > 0) {
    $summary .= ' Skipped ' . $skipped . ' row(s).';
    if (!empty($errors)) {
        $summary .= ' First issue: ' . $errors[0];
    }
}
if ($emailFailed > 0) {
    $summary .= ' Password setup emails failed for ' . $emailFailed . ' account(s).';
}

importRedirect($adminId, $summary, false);
