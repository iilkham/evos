<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

$id = (int)($_POST["id"] ?? 0);
$name = trim($_POST["name"] ?? "");
$category = trim($_POST["category"] ?? "");
$description = trim($_POST["description"] ?? "");
$price = (int)($_POST["price"] ?? 0);
$image = trim($_POST["image"] ?? "");

if ($name === "" || $category === "" || $price <= 0 || $image === "") {
    header("Location: ../admin.php?tab=menu");
    exit;
}

if ($id > 0) {
    $stmt = $pdo->prepare("
        UPDATE products 
        SET name = ?, category = ?, description = ?, price = ?, image = ?
        WHERE id = ?
    ");
    $stmt->execute([$name, $category, $description, $price, $image, $id]);
} else {
    $stmt = $pdo->prepare("
        INSERT INTO products (name, category, description, price, image)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$name, $category, $description, $price, $image]);
}

header("Location: ../admin.php?tab=menu");
exit;