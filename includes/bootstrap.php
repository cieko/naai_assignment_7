<?php

session_start();

require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/connection.php';

function redirectWithMessage(
    string $type,
    string $message,
    array $params = []
): void {

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];

    $filteredParams = [];

    foreach ($params as $key => $value) {

        if (
            $value !== null
            && $value !== ''
        ) {
            $filteredParams[$key] = $value;
        }
    }

    $scriptName = basename(
        $_SERVER['PHP_SELF']
        ?? 'index.php'
    );

    $query = $filteredParams
        ? '?' . http_build_query($filteredParams)
        : '';

    header(
        'Location: '
        . $scriptName
        . $query
    );

    exit;
}