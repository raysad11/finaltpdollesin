<?php
require_once "inc/functions.php";
require_login();

$id = $_POST["id"];
$db = db_connect();

$stmt = $db->prepare("DELETE FROM visitors WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: dashboard.php");
