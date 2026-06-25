<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/analysis-crud.php';

$conn = connection();

$records = getExaminationRecords(
    $conn
);

header(
    'Content-Type: text/csv'
);

header(
    'Content-Disposition: attachment; filename="results.csv"'
);

$output = fopen(
    'php://output',
    'w'
);

fputcsv(
    $output,
    [
        'Student ID',
        'Student Name',
        'Department',
        'Semester',
        'Subject',
        'Internal Marks',
        'External Marks',
        'Attendance %',
        'Total Marks',
        'Grade',
        'Status'
    ]
);

foreach ($records as $record) {

    fputcsv(
        $output,
        [
            $record['student_id'],
            $record['student_name'],
            $record['dept_name'],
            $record['semester'],
            $record['subject_name'],
            $record['internal_marks'],
            $record['external_marks'],
            $record['attendance_perc'],
            $record['total_marks'],
            $record['grade'],
            $record['result_status']
        ]
    );
}

fclose($output);

exit;