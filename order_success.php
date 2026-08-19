<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$orderId = (int)($_SESSION["last_order_id"] ?? 0);

if ($orderId <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $_SESSION["user_id"]]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT order_items.*, products.name
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = ?
");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ оформлен EVOS</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/checkout.css">
</head>
<body>

<main class="success-page">
    <div class="success-card">
        <div class="success-icon">✓</div>
        <h1>Заказ успешно оформлен</h1>

        <p>
            Спасибо, <?= htmlspecialchars($order["name"]) ?>.
            Ваш заказ №<?= $order["id"] ?> принят.
        </p>

        <p>
            Телефон: <b><?= htmlspecialchars($order["phone"]) ?></b><br>
            Адрес: <b><?= htmlspecialchars($order["address"]) ?></b><br>
            Сумма: <b><?= number_format($order["total_price"], 0, "", " ") ?> сум</b>
        </p>

        <a href="index.php" class="btn btn--primary">Вернуться на главную</a>
    </div>
</main>

</body>
</html>