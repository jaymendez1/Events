<?php
/**
 * Database connection for XAMPP (MySQL/MariaDB).
 * Edit $dbname if you use a different database name.
 * After you run database_schema.txt in phpMyAdmin, this file should work as-is.
 */
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'event_system';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die('Could not connect to MySQL: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
