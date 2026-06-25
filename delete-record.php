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

deleteRecord(
    $conn,
    $id
);

header(
    'Location: view-results.php'
);

exit;