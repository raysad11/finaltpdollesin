<?php
session_start();

// Correctly define constants
define('HOST', 'localhost');
define('USER', 'root');
define('PASS', 'password123'); // or '' if no password
define('NAME', 'visitor_system');

// Database connection function
function db_connect() {
    $db = new mysqli(HOST, USER, PASS, NAME);
    if ($db->connect_error) {
        die("DB Error: " . $db->connect_error);
    }
    return $db;
}
