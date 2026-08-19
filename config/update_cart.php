<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$userId = (int)$_SESSION["user_id"];
$productId = (int)($_POST["product_id"] ?? 0);
$action = $_POST["action"] ?? "";

$stmt = $pdo->prepare("SELECT * FROM cart_items WHERE user_id = ? AND product_id = ?");
$stmt->execute([$userId, $productId]);
$item = $stmt->fetch();

if ($item) {
    if ($action === "plus") {
        $stmt = $pdo->prepare("UPDATE cart_items SET quantity = quantity + 1 WHERE id = ?");
        $stmt->execute([$item["id"]]);
    }

    if ($action === "minus") {
        if ($item["quantity"] <= 1) {
            $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ?");
            $stmt->execute([$item["id"]]);
        } else {
            $stmt = $pdo->prepare("UPDATE cart_items SET quantity = quantity - 1 WHERE id = ?");
            $stmt->execute([$item["id"]]);
        }
    }
}

header("Location: ../cart.php");
exit;