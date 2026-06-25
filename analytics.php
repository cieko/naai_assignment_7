<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/analysis-crud.php';

$conn = connection();

$passPercentage = getPassPercentage(
    $conn
);

$averageGPA = getAverageGPA(
    $conn
);

$subjectAnalytics = getSubjectWiseAnalytics(
    $conn
);

$semesterComparison = getSemesterComparison(
    $conn
);

$departmentPerformance = getDepartmentWisePerformance(
    $conn
);

$predictedFailStudents = getPredictedFailStudents(
    $conn
);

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
        Analytics Dashboard
    </title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <main class="container">

        <section
            aria-labelledby="analytics-overview"
        >

            <h2 id="analytics-overview">
                Academic Analytics Overview
            </h2>

            <div class="dashboard-cards">

                <article class="card">

                    <h3>
                        Pass Percentage
                    </h3>

                    <p>
                        <?= $passPercentage ?>%
                    </p>

                </article>

                <article class="card">

                    <h3>
                        Average GPA
                    </h3>

                    <p>
                        <?= $averageGPA ?>
                    </p>

                </article>

            </div>

        </section>

        <?php require __DIR__ . '/partials/subject-analytics-table.php'; ?>

        <?php require __DIR__ . '/partials/semester-comparison-table.php'; ?>

        <?php require __DIR__ . '/partials/department-performance-table.php'; ?>

        <?php require __DIR__ . '/partials/predicted-fail-table.php'; ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</body>

</html>