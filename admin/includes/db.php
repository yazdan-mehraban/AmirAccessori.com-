<?php
declare(strict_types=1);

/**
 * Shared mysqli connection for the admin panel.
 * Local XAMPP defaults. Do not point this at production during development.
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'amiraccessori';

$db = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
mysqli_set_charset($db, 'utf8mb4');
