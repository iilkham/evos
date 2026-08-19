<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($name === "" || $email === "" || $password === "") {
    $_SESSION["register_error"] = "Заполните все поля.";
    header("Location: ../register.php");
    exit;
}

if (strlen($password) < 6) {
    $_SESSION["register_error"] = "Пароль должен содержать минимум 6 символов.";
    header("Location: ../register.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    $_SESSION["register_error"] = "Пользователь с таким email уже зарегистрирован.";
    header("Location: ../register.php");
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->execute([$name, $email, $hash]);

$_SESSION["user_id"] = $pdo->lastInsertId();
$_SESSION["user_name"] = $name;

header("Location: ../index.php");
exit;