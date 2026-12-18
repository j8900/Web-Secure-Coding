<?php
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    error_reporting(E_ALL);


    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $con = mysqli_connect("localhost", "DB_USER", "DB_PASSWORD", "DB_NAME");
        mysqli_set_charset($con, "utf8mb4");
    } catch (Exception $e) {

        error_log("[DB ERROR] " . $e->getMessage());

        header("Location: /error/error.php?code=500");
        exit;
    }
?>