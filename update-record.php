<?php

require_once __DIR__
    . '/includes/bootstrap.php';

require_once __DIR__
    . '/includes/analysis-crud.php';

$conn = connection();

if (
    $_SERVER['REQUEST_METHOD']
    !== 'POST'
) {

    header(
        'Location: view-results.php'
    );

    exit;
}

$id = (int) (
    $_POST['id']
    ?? 0
);

$internalMarks = (int) (
    $_POST['internal_marks']
    ?? 0
);

$externalMarks = (int) (
    $_POST['external_marks']
    ?? 0
);

$attendancePercentage = (int) (
    $_POST['attendance_perc']
    ?? 0
);

updateRecord(
    $conn,
    $id,
    $internalMarks,
    $externalMarks,
    $attendancePercentage
);

header(
    'Location: view-results.php'
);

exit;