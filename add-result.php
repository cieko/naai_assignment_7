<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/analysis-crud.php';

$conn = connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $studentId = trim(
        $_POST['student_id'] ?? ''
    );

    $studentName = trim(
        $_POST['student_name'] ?? ''
    );

    $department = trim(
        $_POST['department'] ?? ''
    );

    $semester = (int) (
        $_POST['semester'] ?? 0
    );

    $subjectName = trim(
        $_POST['subject_name'] ?? ''
    );

    $internalMarks = (int) (
        $_POST['internal_marks'] ?? 0
    );

    $externalMarks = (int) (
        $_POST['external_marks'] ?? 0
    );

    $attendancePercentage = (int) (
        $_POST['attendance_perc'] ?? 0
    );

    if (
        $studentId === ''
        || $studentName === ''
        || $department === ''
        || $semester < 1
        || $subjectName === ''
    ) {

        redirectWithMessage(
            'error',
            'Please fill all required fields.'
        );
    }

    createStudent(
        $conn,
        $studentId,
        $studentName,
        $department
    );

    $success = createExaminationRecord(
        $conn,
        $studentId,
        $semester,
        $subjectName,
        $internalMarks,
        $externalMarks,
        $attendancePercentage
    );

    if ($success) {

        redirectWithMessage(
            'success',
            'Result added successfully.'
        );
    }

    redirectWithMessage(
        'error',
        'Unable to save result.'
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Add Result
    </title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <main class="container">

        <?php require __DIR__ . '/partials/flash.php'; ?>

        <?php require __DIR__ . '/partials/add-result-form.php'; ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</body>

</html>