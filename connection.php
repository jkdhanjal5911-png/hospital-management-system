<?php

// 🔴 SHOW ERRORS (optional but useful)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ DATABASE DETAILS (XAMPP)
$servername = "localhost";   // ❗ IMPORTANT (not "db")
$username   = "root";        // default XAMPP username
$password   = "";            // default password empty
$dbname     = "edoc";        // your imported database name

// ✅ CREATE CONNECTION
$database = new mysqli($servername, $username, $password, $dbname);

// ❌ CHECK CONNECTION
if ($database->connect_error) {
    die("Connection Failed: " . $database->connect_error);
}

// ✅ OPTIONAL SUCCESS CHECK
// echo "Connected Successfully";

?>