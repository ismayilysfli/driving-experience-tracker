<?php
require_once "includeDB.inc.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit();
}
$username = trim($_POST["username"]);
$email    = trim($_POST["email"]);
$password = $_POST["password"];
$confirm  = $_POST["confirm_password"];
if ($password !== $confirm) {
    die("Error: Passwords do not match. <a href='register.php'>Try again</a>");
}
$sql = "SELECT id FROM users WHERE username = :username OR email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":username" => $username,
    ":email"    => $email
]);
if ($stmt->fetch()) {
    die("Error: Username or Email already taken. <a href='register.php'>Try again</a>");
}
$hashed = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO users (username, email, password_hash)
        VALUES (:username, :email, :password_hash)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":username"      => $username,
    ":email"         => $email,
    ":password_hash" => $hashed
]);
echo "<h3>Registration successful!</h3>";
echo "<a href='login.php'>Go to Login</a>";
?>
