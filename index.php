<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/analysis-crud.php';

$conn = connection();

$search = trim($_GET['search'] ?? '');

$dashboardStats = getDashboardStats($conn);

$records = $search !== ''
    ? searchResults($conn, $search)
    : getExaminationRecords($conn);

$topperResult = getTopperLeaderboard($conn);

$atRiskResult = getAtRiskStudents($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Analytics & Examination Analysis</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

    <main class="container">

        <?php require __DIR__ . '/partials/flash.php'; ?>

        <?php require __DIR__ . '/partials/dashboard-cards.php'; ?>

        <?php require __DIR__ . '/partials/search-form.php'; ?>

        <?php require __DIR__ . '/partials/records-table.php'; ?>

        <?php require __DIR__ . '/partials/topper-table.php'; ?>

        <?php require __DIR__ . '/partials/at-risk-table.php'; ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>