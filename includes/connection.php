<?php

function connection()
{
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbName = "db_analysis";

    // connect to MySQL server
    $serverConnection = mysqli_connect($host, $username, $password);

    if (!$serverConnection) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Create database if not exist
    $createDatabaseSQLQuery = "CREATE DATABASE IF NOT EXISTS `$dbName`";
    mysqli_query($serverConnection, $createDatabaseSQLQuery);

    mysqli_close($serverConnection);

    // the database connection
    $conn = mysqli_connect($host, $username, $password, $dbName);

    if (!$conn) {
        die("Unable to connect to project database: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, "utf8mb4");

    createTableQuery($conn);

    return $conn;
}
