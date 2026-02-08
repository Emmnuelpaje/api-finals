<!DOCTYPE html>
<html>
<head>
<title>API Finals</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<div id="particles"></div>

<div class="container text-center mt-5">
    <h1 class="title">💜 API FINALS PROJECT 💜</h1>

    <button class="btn btn-purple m-2" onclick="loadUsers()">REST API</button>
    <button class="btn btn-purple m-2" onclick="loadCount()">WEB API</button>
    <button class="btn btn-purple m-2" onclick="loadSOAP()">SOAP API</button>

    <pre id="output" class="mt-4"></pre>
</div>

<script src="script.js"></script>
</body>
</html>
