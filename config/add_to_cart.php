<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    $_SESSION["login_error"] = "Сначала войдите в аккаунт, чтобы добавить блюдо в корзину.";
    header("Location: ../login.php");
    exit;
}

$productId = (int)($_POST["product_id"] ?? 0);
$userId = (int)$_SESSION["user_id"];

$stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
$stmt->execute([$productId]);

if (!$stmt->fetch()) {
    header("Location: ../menu.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
$stmt->execute([$userId, $productId]);
$item = $stmt->fetch();

if ($item) {
    $stmt = $pdo->prepare("UPDATE cart_items SET quantity = quantity + 1 WHERE id = ?");
    $stmt->execute([$item["id"]]);
} else {
    $stmt = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, 1)");
    $stmt->execute([$userId, $productId]);
}

header("Location: ../cart.php");
exit;