<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

/*
 REST API:
 Returns a list of users in JSON format.
 Uses HTTP GET and is stateless.
*/

$result = $conn->query("SELECT * FROM users");
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode($users);
?>
