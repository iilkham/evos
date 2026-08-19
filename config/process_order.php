<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    $_SESSION["login_error"] = "Сначала войдите в аккаунт, чтобы оформить заказ.";
    header("Location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../checkout.php");
    exit;
}

$userId = (int)$_SESSION["user_id"];

$name = trim($_POST["name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$address = trim($_POST["address"] ?? "");
$comment = trim($_POST["comment"] ?? "");
$deliveryType = $_POST["delivery_type"] ?? "delivery";
$paymentType = $_POST["payment_type"] ?? "cash";

if ($name === "" || $phone === "" || $address === "") {
    $_SESSION["order_error"] = "Заполните имя, телефон и адрес.";
    header("Location: ../checkout.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT cart_items.*, products.name, products.price
    FROM cart_items
    JOIN products ON cart_items.product_id = products.id
    WHERE cart_items.user_id = ?
");
$stmt->execute([$userId]);
$cart = $stmt->fetchAll();

if (empty($cart)) {
    header("Location: ../cart.php");
    exit;
}

$total = 0;
$orderDetailsArray = [];

foreach ($cart as $item) {
    $itemTotal = $item["price"] * $item["quantity"];
    $total += $itemTotal;

    $orderDetailsArray[] = $item["name"] . " x " . $item["quantity"];
}

$orderDetails = implode("\n", $orderDetailsArray);

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare("
        INSERT INTO orders 
        (user_id, name, phone, address, comment, delivery_type, payment_type, total_price, order_details, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'new')
    ");

    $stmt->execute([
        $userId,
        $name,
        $phone,
        $address,
        $comment,
        $deliveryType,
        $paymentType,
        $total,
        $orderDetails
    ]);

    $orderId = $pdo->lastInsertId();

    $stmt = $pdo->prepare("
        INSERT INTO order_items 
        (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");

    foreach ($cart as $item) {
        $stmt->execute([
            $orderId,
            $item["product_id"],
            $item["quantity"],
            $item["price"]
        ]);
    }

    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
    $stmt->execute([$userId]);

    $pdo->commit();

    $_SESSION["last_order_id"] = $orderId;

    header("Location: ../order_success.php");
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    die("Ошибка оформления заказа: " . $e->getMessage());
}