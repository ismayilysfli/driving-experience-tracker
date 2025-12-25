<?php
require_once "includeDB.inc.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}
$email    = trim($_POST["email"]);
$password = $_POST["password"];
$sql = "SELECT id, username, password_hash FROM users WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute([":email" => $email]);
$user = $stmt->fetch();
if (!$user) {
    die("Error: No account found with this email. <a href='login.php'>Try again</a>");
}
if (!password_verify($password, $user["password_hash"])) {
    die("Error: Incorrect password. <a href='login.php'>Try again</a>");
}
$_SESSION["user_id"]   = $user["id"];
$_SESSION["username"]  = $user["username"];
header("Location: landingPage.php");
exit();
?>
