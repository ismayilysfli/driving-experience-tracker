<?php require_once "includeDB.inc.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<style>
body{font-family:Arial;background:linear-gradient(135deg,#6a11cb,#2575fc);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;margin:0}
.card{width:100%;max-width:520px;background:#fff;border-radius:14px;padding:26px;box-shadow:0 20px 60px rgba(0,0,0,.2)}
h2{margin:0 0 18px 0}
label{display:block;font-weight:700;margin:12px 0 6px}
input{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:10px;font-size:15px}
button{width:100%;padding:12px;border:none;border-radius:10px;background:#ff5722;color:#fff;font-weight:800;font-size:16px;cursor:pointer;margin-top:16px}
button:hover{background:#e64a19}
a{display:inline-block;margin-top:14px;color:#2563eb;text-decoration:none;font-weight:700}
a:hover{text-decoration:underline}
</style>
</head>
<body>
<div class="card">
    <h2>Create an Account</h2>
    <form action="register_process.php" method="post">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>
        <button type="submit">Register</button>
    </form>
    <a href="login.php">Already have an account?</a>
</div>
</body>
</html>
