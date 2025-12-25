<?php
require_once "includeDB.inc.php";
ensure_logged_in();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome</title>
<style>
body{font-family:Arial;background:linear-gradient(135deg,#6a11cb,#2575fc);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;margin:0}
.card{width:100%;max-width:720px;background:#fff;border-radius:14px;padding:28px;box-shadow:0 20px 60px rgba(0,0,0,.2)}
h1{margin:0 0 10px 0}
p{margin:0 0 18px 0;color:#475569}
.actions{display:flex;gap:14px;flex-wrap:wrap;margin-top:10px}
.btn{display:inline-block;padding:12px 14px;border-radius:10px;background:#2563eb;color:#fff;text-decoration:none;font-weight:800}
.btn:hover{filter:brightness(.95)}
.btn.secondary{background:#ff5722}
.logout{display:inline-block;margin-top:18px;color:#ef4444;text-decoration:none;font-weight:800}
.logout:hover{text-decoration:underline}
</style>
</head>
<body>
<div class="card">
    <h1>Hello, <?= htmlspecialchars($_SESSION["username"]) ?>!</h1>
    <p>What would you like to do?</p>
    <div class="actions">
        <a class="btn secondary" href="driving_experience.php">➕ Add New Driving Experience</a>
        <a class="btn" href="dashboard.php">📊 View Dashboard</a>
    </div>
    <a class="logout" href="logout.php">Logout</a>
</div>
</body>
</html>
