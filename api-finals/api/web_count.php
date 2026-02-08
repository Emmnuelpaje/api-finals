<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";


$result = $conn->query("SELECT COUNT(*) AS total FROM users");
$data = $result->fetch_assoc();

echo json_encode($data);
?>
