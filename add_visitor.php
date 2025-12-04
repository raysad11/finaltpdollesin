<?php
require_once "inc/functions.php";
require_login();

$name = $_POST["visitor_name"];
$type = $_POST["visit_type"];
$date = date("Y-m-d");

$db = db_connect();
$stmt = $db->prepare("INSERT INTO visitors (visitor_name, visit_date, visit_type) VALUES (?,?,?)");
$stmt->bind_param("sss", $name, $date, $type);
$stmt->execute();

header("Location: dashboard.php");
