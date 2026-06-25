<?php

/**
 * ------------------------------------------
 * Calculation Helpers
 * ------------------------------------------
 */

function calculateTotalMarks(
    int $internalMarks,
    int $externalMarks
): int {
    return $internalMarks + $externalMarks;
}

function calculateGrade(
    int $totalMarks
): string {

    if ($totalMarks >= 90) {
        return 'O';
    }

    if ($totalMarks >= 80) {
        return 'A+';
    }

    if ($totalMarks >= 70) {
        return 'A';
    }

    if ($totalMarks >= 60) {
        return 'B+';
    }

    if ($totalMarks >= 50) {
        return 'B';
    }

    if ($totalMarks >= 40) {
        return 'C';
    }

    return 'F';
}

function calculateResultStatus(
    int $totalMarks
): string {
    return $totalMarks >= 40
        ? 'PASS'
        : 'FAIL';
}

function calculateGPA(
    int $totalMarks
): float {

    if ($totalMarks >= 90) {
        return 10.0;
    }

    if ($totalMarks >= 80) {
        return 9.0;
    }

    if ($totalMarks >= 70) {
        return 8.0;
    }

    if ($totalMarks >= 60) {
        return 7.0;
    }

    if ($totalMarks >= 50) {
        return 6.0;
    }

    if ($totalMarks >= 40) {
        return 5.0;
    }

    return 0.0;
}

/**
 * ------------------------------------------
 * Student Operations
 * ------------------------------------------
 */

function createStudent(
    mysqli $conn,
    string $studentId,
    string $studentName,
    string $department
): bool {

    $query = "
        INSERT INTO students (
            student_id,
            student_name,
            dept_name
        )
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
            student_name = VALUES(student_name),
            dept_name = VALUES(dept_name)
    ";

    $stmt = mysqli_prepare(
        $conn,
        $query
    );

    mysqli_stmt_bind_param(
        $stmt,
        'sss',
        $studentId,
        $studentName,
        $department
    );

    return mysqli_stmt_execute(
        $stmt
    );
}

function getStudents(
    mysqli $conn
): array {

    $query = "
        SELECT *
        FROM students
        ORDER BY student_name
    ";

    $result = mysqli_query(
        $conn,
        $query
    );

    return mysqli_fetch_all(
        $result,
        MYSQLI_ASSOC
    );
}

/**
 * ------------------------------------------
 * Examination Records
 * ------------------------------------------
 */

function createExaminationRecord(
    mysqli $conn,
    string $studentId,
    int $semester,
    string $subjectName,
    int $internalMarks,
    int $externalMarks,
    int $attendancePercentage
): bool {

    $totalMarks = calculateTotalMarks(
        $internalMarks,
        $externalMarks
    );

    $grade = calculateGrade(
        $totalMarks
    );

    $status = calculateResultStatus(
        $totalMarks
    );

    $query = "
        INSERT INTO examination_records (
            student_id,
            semester,
            subject_name,
            internal_marks,
            external_marks,
            attendance_perc,
            total_marks,
            grade,
            result_status
        )
        VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?
        )
    ";

    $stmt = mysqli_prepare(
        $conn,
        $query
    );

    mysqli_stmt_bind_param(
        $stmt,
        'sisiiiiss',
        $studentId,
        $semester,
        $subjectName,
        $internalMarks,
        $externalMarks,
        $attendancePercentage,
        $totalMarks,
        $grade,
        $status
    );

    return mysqli_stmt_execute(
        $stmt
    );
}

function getExaminationRecords(
    mysqli $conn
): array {

    $query = "
        SELECT
            er.*,
            s.student_name,
            s.dept_name
        FROM examination_records er
        INNER JOIN students s
            ON s.student_id = er.student_id
        ORDER BY er.created_at DESC
    ";

    $result = mysqli_query(
        $conn,
        $query
    );

    return mysqli_fetch_all(
        $result,
        MYSQLI_ASSOC
    );
}

function getRecordById(
    mysqli $conn,
    int $id
): ?array {

    $query = "
        SELECT
            er.*,
            s.student_name,
            s.dept_name
        FROM examination_records er
        INNER JOIN students s
            ON s.student_id = er.student_id
        WHERE er.id = ?
    ";

    $stmt = mysqli_prepare(
        $conn,
        $query
    );

    mysqli_stmt_bind_param(
        $stmt,
        'i',
        $id
    );

    mysqli_stmt_execute(
        $stmt
    );

    $result = mysqli_stmt_get_result(
        $stmt
    );

    return mysqli_fetch_assoc(
        $result
    ) ?: null;
}

function searchResults(
    mysqli $conn,
    string $search
): array {

    $search = '%' . $search . '%';

    $query = "
        SELECT
            er.*,
            s.student_name,
            s.dept_name
        FROM examination_records er
        INNER JOIN students s
            ON s.student_id = er.student_id
        WHERE
            s.student_name LIKE ?
            OR s.student_id LIKE ?
            OR s.dept_name LIKE ?
        ORDER BY er.created_at DESC
    ";

    $stmt = mysqli_prepare(
        $conn,
        $query
    );

    mysqli_stmt_bind_param(
        $stmt,
        'sss',
        $search,
        $search,
        $search
    );

    mysqli_stmt_execute(
        $stmt
    );

    $result = mysqli_stmt_get_result(
        $stmt
    );

    return mysqli_fetch_all(
        $result,
        MYSQLI_ASSOC
    );
}

function updateRecord(
    mysqli $conn,
    int $id,
    int $internalMarks,
    int $externalMarks,
    int $attendancePercentage
): bool {

    $totalMarks = calculateTotalMarks(
        $internalMarks,
        $externalMarks
    );

    $grade = calculateGrade(
        $totalMarks
    );

    $status = calculateResultStatus(
        $totalMarks
    );

    $query = "
        UPDATE examination_records
        SET
            internal_marks = ?,
            external_marks = ?,
            attendance_perc = ?,
            total_marks = ?,
            grade = ?,
            result_status = ?
        WHERE id = ?
    ";

    $stmt = mysqli_prepare(
        $conn,
        $query
    );

    mysqli_stmt_bind_param(
        $stmt,
        'iiiissi',
        $internalMarks,
        $externalMarks,
        $attendancePercentage,
        $totalMarks,
        $grade,
        $status,
        $id
    );

    return mysqli_stmt_execute(
        $stmt
    );
}

function deleteRecord(
    mysqli $conn,
    int $id
): bool {

    $query = "
        DELETE FROM examination_records
        WHERE id = ?
    ";

    $stmt = mysqli_prepare(
        $conn,
        $query
    );

    mysqli_stmt_bind_param(
        $stmt,
        'i',
        $id
    );

    return mysqli_stmt_execute(
        $stmt
    );
}

/**
 * ------------------------------------------
 * Dashboard Analytics
 * ------------------------------------------
 */

function getDashboardStats(
    mysqli $conn
): array {

    $query = "
        SELECT
            COUNT(*) AS total_records,

            SUM(
                result_status = 'PASS'
            ) AS total_pass,

            SUM(
                result_status = 'FAIL'
            ) AS total_fail,

            ROUND(
                AVG(total_marks),
                2
            ) AS average_marks
        FROM examination_records
    ";

    $result = mysqli_query(
        $conn,
        $query
    );

    return mysqli_fetch_assoc(
        $result
    );
}

function getTopperLeaderboard(
    mysqli $conn
): mysqli_result {

    $query = "
        SELECT
            s.student_id,
            s.student_name,
            ROUND(
                AVG(er.total_marks),
                2
            ) AS average_marks
        FROM examination_records er
        INNER JOIN students s
            ON s.student_id = er.student_id
        GROUP BY er.student_id
        ORDER BY average_marks DESC
        LIMIT 10
    ";

    return mysqli_query(
        $conn,
        $query
    );
}

function getAtRiskStudents(
    mysqli $conn
): mysqli_result {

    $query = "
        SELECT
            s.student_id,
            s.student_name,
            er.subject_name,
            er.total_marks,
            er.attendance_perc
        FROM examination_records er
        INNER JOIN students s
            ON s.student_id = er.student_id
        WHERE
            er.total_marks < 40
            OR er.attendance_perc < 75
        ORDER BY er.total_marks ASC
    ";

    return mysqli_query(
        $conn,
        $query
    );
}

function getSubjectWiseAnalytics(
    mysqli $conn
): mysqli_result {

    $query = "
        SELECT
            subject_name,

            COUNT(*) AS total_students,

            ROUND(
                AVG(total_marks),
                2
            ) AS average_marks,

            ROUND(
                AVG(attendance_perc),
                2
            ) AS average_attendance

        FROM examination_records

        GROUP BY subject_name

        ORDER BY average_marks DESC
    ";

    return mysqli_query(
        $conn,
        $query
    );
}

function getSemesterComparison(
    mysqli $conn
): mysqli_result {

    $query = "
        SELECT
            semester,

            COUNT(*) AS total_records,

            ROUND(
                AVG(total_marks),
                2
            ) AS average_marks,

            ROUND(
                AVG(attendance_perc),
                2
            ) AS average_attendance

        FROM examination_records

        GROUP BY semester

        ORDER BY semester
    ";

    return mysqli_query(
        $conn,
        $query
    );
}

function getDepartmentWisePerformance(
    mysqli $conn
): mysqli_result {

    $query = "
        SELECT
            s.dept_name,

            COUNT(*) AS total_records,

            ROUND(
                AVG(er.total_marks),
                2
            ) AS average_marks

        FROM examination_records er

        INNER JOIN students s
            ON s.student_id = er.student_id

        GROUP BY s.dept_name

        ORDER BY average_marks DESC
    ";

    return mysqli_query(
        $conn,
        $query
    );
}

function getPassPercentage(
    mysqli $conn
): float {

    $query = "
        SELECT
            ROUND(
                (
                    SUM(
                        result_status = 'PASS'
                    ) * 100
                ) / COUNT(*),
                2
            ) AS pass_percentage

        FROM examination_records
    ";

    $result = mysqli_query(
        $conn,
        $query
    );

    $row = mysqli_fetch_assoc(
        $result
    );

    return (float) (
        $row['pass_percentage']
        ?? 0
    );
}

function getAverageGPA(
    mysqli $conn
): float {

    $query = "
        SELECT
            ROUND(
                AVG(
                    CASE

                        WHEN total_marks >= 90
                            THEN 10

                        WHEN total_marks >= 80
                            THEN 9

                        WHEN total_marks >= 70
                            THEN 8

                        WHEN total_marks >= 60
                            THEN 7

                        WHEN total_marks >= 50
                            THEN 6

                        WHEN total_marks >= 40
                            THEN 5

                        ELSE 0

                    END
                ),
                2
            ) AS average_gpa

        FROM examination_records
    ";

    $result = mysqli_query(
        $conn,
        $query
    );

    $row = mysqli_fetch_assoc(
        $result
    );

    return (float) (
        $row['average_gpa']
        ?? 0
    );
}

function getPredictedFailStudents(
    mysqli $conn
): mysqli_result {

    $query = "
        SELECT
            s.student_id,
            s.student_name,
            er.subject_name,
            er.attendance_perc,
            er.total_marks

        FROM examination_records er

        INNER JOIN students s
            ON s.student_id = er.student_id

        WHERE
            er.attendance_perc < 75
            OR er.total_marks < 50

        ORDER BY er.total_marks ASC
    ";

    return mysqli_query(
        $conn,
        $query
    );
}