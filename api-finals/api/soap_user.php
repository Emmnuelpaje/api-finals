<?php
header("Content-Type: text/xml");
require_once __DIR__ . "/../config/db.php";

/*
 SOAP API:
 Returns a single user wrapped in a SOAP envelope.
 Demonstrates legacy API architecture using XML.
*/

$result = $conn->query("SELECT * FROM users LIMIT 1");
$user = $result->fetch_assoc();

echo '<?xml version="1.0"?>';
?>
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
  <soap:Body>
    <getUser>
      <id><?= $user['id'] ?></id>
      <name><?= $user['name'] ?></name>
      <email><?= $user['email'] ?></email>
    </getUser>
  </soap:Body>
</soap:Envelope>
