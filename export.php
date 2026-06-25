<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/analysis-crud.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <title>Export Results</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php require __DIR__ . '/partials/header.php'; ?>

<main class="container">

    <section aria-labelledby="export-heading">

        <h2 id="export-heading">
            Export Examination Records
        </h2>

        <p>
            Download records in CSV or PDF format.
        </p>

        <ul>

            <li>
                <a href="export-csv.php">
                    Export CSV
                </a>
            </li>

            <!-- <li>
                <a href="export-pdf.php">
                    Export PDF
                </a>
            </li> -->

        </ul>

    </section>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

</body>

</html>