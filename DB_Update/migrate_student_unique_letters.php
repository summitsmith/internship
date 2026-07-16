<?php
// One-time migration: make placement letters student-unique.
// Safe to run multiple times.

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../dbconfig.php';

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_errno) {
    fwrite(STDERR, "Database connection failed\n");
    exit(1);
}

function columnExists(mysqli $conn, string $table, string $column): bool
{
    $tableSafe = mysqli_real_escape_string($conn, $table);
    $columnSafe = mysqli_real_escape_string($conn, $column);
    $sql = "SHOW COLUMNS FROM `{$tableSafe}` LIKE '{$columnSafe}'";
    $res = mysqli_query($conn, $sql);
    return (bool) ($res && mysqli_num_rows($res) > 0);
}

function runOrFail(mysqli $conn, string $sql, string $label): void
{
    if (!mysqli_query($conn, $sql)) {
        throw new RuntimeException($label . ': ' . mysqli_error($conn));
    }
}

try {
    runOrFail($conn, 'START TRANSACTION', 'start transaction');

    if (!columnExists($conn, 'student', 'placement_letter_path')) {
        runOrFail(
            $conn,
            "ALTER TABLE `student` ADD `placement_letter_path` VARCHAR(255) NULL AFTER `placement_id`",
            'add student.placement_letter_path'
        );
        echo "Added column student.placement_letter_path\n";
    } else {
        echo "Column student.placement_letter_path already exists\n";
    }

    if (!columnExists($conn, 'student', 'placement_letter_name')) {
        runOrFail(
            $conn,
            "ALTER TABLE `student` ADD `placement_letter_name` VARCHAR(255) NULL AFTER `placement_letter_path`",
            'add student.placement_letter_name'
        );
        echo "Added column student.placement_letter_name\n";
    } else {
        echo "Column student.placement_letter_name already exists\n";
    }

    $backfillSql = "UPDATE `student` s
                    LEFT JOIN `internplacement` p ON p.`placement_id` = s.`placement_id`
                    SET
                      s.`placement_letter_path` = COALESCE(NULLIF(s.`placement_letter_path`, ''), p.`attachment_letter_path`),
                      s.`placement_letter_name` = COALESCE(NULLIF(s.`placement_letter_name`, ''), p.`attachment_letter_name`)
                    WHERE (s.`placement_letter_path` IS NULL OR TRIM(s.`placement_letter_path`) = '')
                      AND p.`attachment_letter_path` IS NOT NULL
                      AND TRIM(p.`attachment_letter_path`) <> ''";

    runOrFail($conn, $backfillSql, 'backfill student placement letters');
    $updatedRows = mysqli_affected_rows($conn);

    $verifySql = "SELECT
                    COUNT(*) AS total_students,
                    SUM(CASE WHEN s.placement_id IS NOT NULL AND TRIM(s.placement_id) <> '' THEN 1 ELSE 0 END) AS students_with_placement,
                    SUM(CASE WHEN s.placement_letter_path IS NOT NULL AND TRIM(s.placement_letter_path) <> '' THEN 1 ELSE 0 END) AS students_with_student_letter,
                    SUM(CASE WHEN p.attachment_letter_path IS NOT NULL AND TRIM(p.attachment_letter_path) <> '' THEN 1 ELSE 0 END) AS students_with_legacy_placement_letter
                  FROM student s
                  LEFT JOIN internplacement p ON p.placement_id = s.placement_id";

    $verifyRes = mysqli_query($conn, $verifySql);
    if (!$verifyRes) {
        throw new RuntimeException('verify counts: ' . mysqli_error($conn));
    }
    $row = mysqli_fetch_assoc($verifyRes);

    runOrFail($conn, 'COMMIT', 'commit transaction');

    echo "Backfill rows updated: " . (int)$updatedRows . "\n";
    echo "Total students: " . (int)$row['total_students'] . "\n";
    echo "Students with placement: " . (int)$row['students_with_placement'] . "\n";
    echo "Students with student-level letter: " . (int)$row['students_with_student_letter'] . "\n";
    echo "Students with legacy placement-level letter: " . (int)$row['students_with_legacy_placement_letter'] . "\n";
    echo "Migration completed successfully.\n";
} catch (Throwable $e) {
    @mysqli_query($conn, 'ROLLBACK');
    fwrite(STDERR, "Migration failed: " . $e->getMessage() . "\n");
    exit(1);
}
