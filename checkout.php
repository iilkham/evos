<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    $_SESSION["login_error"] = "Сначала войдите в аккаунт, чтобы оформить заказ.";
    header("Location: login.php");
    exit;
}

$userId = (int)$_SESSION["user_id"];

$stmt = $pdo->prepare("
    SELECT cart_items.*, products.name, products.price, products.image
    FROM cart_items
    JOIN products ON cart_items.product_id = products.id
    WHERE cart_items.user_id = ?
");
$stmt->execute([$userId]);
$cart = $stmt->fetchAll();

if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

$total = 0;

foreach ($cart as $item) {
    $total += $item["price"] * $item["quantity"];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оформление заказа EVOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/checkout.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <a href="index.php" class="logo">EVOS</a>

        <nav class="nav" id="nav">
            <a href="index.php" class="nav__link">Главная</a>
            <a href="menu.php" class="nav__link">Меню</a>
            <a href="promotions.php" class="nav__link">Акции</a>
            <a href="contacts.php" class="nav__link">Контакты</a>
            <a href="cart.php" class="nav__link nav__cart">Корзина</a>

            <?php if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin"): ?>
                <a href="admin.php" class="nav__link nav__profile">Админ-панель</a>
            <?php endif; ?>

            <?php if (isset($_SESSION["user_id"])): ?>
                <a href="config/logout.php" class="nav__link nav__profile">Выйти</a>
            <?php else: ?>
                <a href="login.php" class="nav__link nav__profile">Войти</a>
            <?php endif; ?>
        </nav>

        <button class="burger" id="burger">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main>
    <section class="checkout-page">
        <div class="container">
            <span class="page-label">Завершение покупки</span>
            <h1>Оформление заказа</h1>

            <div class="checkout-layout">
                <form action="config/process_order.php" method="post" class="checkout-form" id="checkoutForm">
                    <h2>Данные клиента</h2>

                    <div class="form-grid">
                        <label>
                            Имя
                            <input type="text" name="name" placeholder="Введите имя" required>
                        </label>

                        <label>
                            Телефон
                            <input type="tel" name="phone" placeholder="+998 90 123 45 67" required>
                        </label>
                    </div>

                    <label>
                        Адрес доставки
                        <input type="text" name="address" placeholder="Город, улица, дом, квартира" required>
                    </label>

                    <label>
                        Комментарий к заказу
                        <textarea name="comment" placeholder="Например: не добавлять острый соус"></textarea>
                    </label>

                    <h2>Способ получения</h2>

                    <div class="radio-group">
                        <label class="radio-card">
                            <input type="radio" name="delivery_type" value="delivery" checked>
                            <span>
                                <strong>Доставка</strong>
                                <small>Курьер привезёт заказ по указанному адресу</small>
                            </span>
                        </label>

                        <label class="radio-card">
                            <input type="radio" name="delivery_type" value="pickup">
                            <span>
                                <strong>Самовывоз</strong>
                                <small>Можно забрать заказ в ближайшем ресторане EVOS</small>
                            </span>
                        </label>
                    </div>

                    <h2>Оплата</h2>

                    <div class="radio-group">
                        <label class="radio-card">
                            <input type="radio" name="payment_type" value="cash" checked>
                            <span>
                                <strong>Наличными</strong>
                                <small>Оплата при получении заказа</small>
                            </span>
                        </label>

                        <label class="radio-card">
                            <input type="radio" name="payment_type" value="card">
                            <span>
                                <strong>Картой</strong>
                                <small>Демо-вариант оплаты для учебного проекта</small>
                            </span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn--primary checkout-submit">
                        Подтвердить заказ
                    </button>
                </form>

                <aside class="order-summary">
                    <h2>Ваш заказ</h2>

                    <div class="order-items">
                        <?php foreach ($cart as $item): ?>
                            <div class="order-item">
                                <div>
                                    <strong><?= htmlspecialchars($item["name"]) ?></strong>
                                    <span><?= $item["quantity"] ?> × <?= number_format($item["price"], 0, "", " ") ?> сум</span>
                                </div>
                                <b><?= number_format($item["price"] * $item["quantity"], 0, "", " ") ?> сум</b>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="summary-total">
                        <span>Итого</span>
                        <strong><?= number_format($total, 0, "", " ") ?> сум</strong>
                    </div>

                    <p class="summary-note">
                        После подтверждения заказ будет сохранён. Позже эту часть подключим к таблицам
                        <b>orders</b> и <b>order_items</b> в MySQL.
                    </p>
                </aside>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <a href="index.php" class="logo logo--footer">EVOS</a>
        <p>© <?= date("Y") ?> EVOS. Корпоративный веб-сайт ресторана.</p>
    </div>
</footer>

<script src="js/checkout.js"></script>

</body>
</html>