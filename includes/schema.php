<?php

function createTableQuery(mysqli $conn): void
{
    $studentsTable = "
        CREATE TABLE IF NOT EXISTS students (
            student_id VARCHAR(20) PRIMARY KEY,
            student_name VARCHAR(100) NOT NULL,
            dept_name VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ";

    $recordsTable = "
        CREATE TABLE IF NOT EXISTS examination_records (
            id INT AUTO_INCREMENT PRIMARY KEY,

            student_id VARCHAR(20) NOT NULL,

            semester TINYINT UNSIGNED NOT NULL,
            subject_name VARCHAR(100) NOT NULL,

            internal_marks TINYINT UNSIGNED NOT NULL,
            external_marks TINYINT UNSIGNED NOT NULL,

            attendance_perc TINYINT UNSIGNED NOT NULL,

            total_marks TINYINT UNSIGNED NOT NULL,

            grade CHAR(2) NOT NULL,

            result_status ENUM('PASS', 'FAIL') NOT NULL,

            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

            CONSTRAINT fk_student
                FOREIGN KEY (student_id)
                REFERENCES students(student_id)
                ON DELETE CASCADE,

            UNIQUE KEY uq_student_subject_semester (
                student_id,
                semester,
                subject_name
            ),

            CHECK (attendance_perc BETWEEN 0 AND 100),
            CHECK (internal_marks BETWEEN 0 AND 30),
            CHECK (external_marks BETWEEN 0 AND 70),
            CHECK (total_marks BETWEEN 0 AND 100)
        );
    ";

    mysqli_query($conn, $studentsTable);
    mysqli_query($conn, $recordsTable);
}