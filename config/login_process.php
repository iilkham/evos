<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($email === "" || $password === "") {
    $_SESSION["login_error"] = "Заполните email и пароль.";
    header("Location: ../login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION["login_error"] = "Вы не зарегистрированы в системе.";
    header("Location: ../login.php");
    exit;
}

if (!password_verify($password, $user["password"])) {
    $_SESSION["login_error"] = "Неверный пароль.";
    header("Location: ../login.php");
    exit;
}

$_SESSION["user_id"] = $user["id"];
$_SESSION["user_name"] = $user["name"];
$_SESSION["user_role"] = $user["role"];

header("Location: ../index.php");
exit;