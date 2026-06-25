<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/analysis-crud.php';

$conn = connection();

$search = trim(
    $_GET['search'] ?? ''
);

$records = $search !== ''
    ? searchResults($conn, $search)
    : getExaminationRecords($conn);

$editId = isset($_GET['edit'])
    ? (int) $_GET['edit']
    : null;

$editingRecord = null;

if ($editId) {

    $editingRecord =
        getRecordById(
            $conn,
            $editId
        );

}

$deleteId = isset($_GET['delete'])
    ? (int) $_GET['delete']
    : null;

$deletingRecord = null;

if ($deleteId > 0) {

    $deletingRecord = getRecordById(
        $conn,
        $deleteId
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
        View Results
    </title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <main class="container">

        <?php require __DIR__ . '/partials/flash.php'; ?>

        <?php require __DIR__ . '/partials/search-form.php'; ?>

        <?php require __DIR__ . '/partials/view-results-table.php'; ?>

        <?php

        if ($editingRecord) {

            require __DIR__
                . '/partials/edit-result-modal.php';

        } ?>

        <?php

        if ($deletingRecord) {

            require __DIR__
                . '/partials/delete-record-modal.php';

        } ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</body>

</html>