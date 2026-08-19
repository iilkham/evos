<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

$orderId = (int)($_POST["order_id"] ?? 0);

if ($orderId > 0) {
    $stmt = $pdo->prepare("UPDATE orders SET status = 'completed' WHERE id = ?");
    $stmt->execute([$orderId]);
}

header("Location: ../admin.php?tab=orders&status=active");
exit;