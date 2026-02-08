// Falling hearts
const container = document.getElementById("particles");

for (let i = 0; i < 40; i++) {
    let span = document.createElement("span");
    span.innerHTML = "💜";
    span.style.left = Math.random() * 100 + "vw";
    span.style.animationDuration = (3 + Math.random() * 5) + "s";
    span.style.fontSize = (14 + Math.random() * 20) + "px";
    container.appendChild(span);
}

// REST
function loadUsers() {
    fetch("api/rest_users.php")
        .then(res => res.json())
        .then(data => {
            document.getElementById("output").textContent =
                JSON.stringify(data, null, 2);
        });
}

// WEB
function loadCount() {
    fetch("api/web_count.php")
        .then(res => res.json())
        .then(data => {
            document.getElementById("output").textContent =
                "Total Users: " + data.total;
        });
}

// SOAP
function loadSOAP() {
    fetch("api/soap_user.php")
        .then(res => res.text())
        .then(data => {
            document.getElementById("output").textContent = data;
        });
}
