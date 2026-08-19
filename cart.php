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

    $total = 0;

    foreach ($cart as $item) {
        $total += $item["price"] * $item["quantity"];
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина EVOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/cart.css">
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
            <a href="cart.php" class="nav__link nav__cart active">Корзина</a>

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
    <section class="cart-page">
        <div class="container">
            <span class="page-label">Ваш заказ</span>
            <h1>Корзина</h1>

            <?php if (empty($cart)): ?>
                <div class="cart-empty">
                    <img src="images/empty-cart.png" alt="Пустая корзина">
                    <h2>Корзина пока пустая</h2>
                    <p>Перейдите в меню и добавьте блюда, которые хотите заказать.</p>
                    <a href="menu.php" class="btn btn--primary">Перейти в меню</a>
                </div>
            <?php else: ?>
                <div class="cart-layout">
                    <div class="cart-list">
                        <?php foreach ($cart as $item): ?>
                            <article class="cart-item">
                                <div class="cart-item__image">
                                    <img src="<?= htmlspecialchars($item["image"]) ?>" alt="<?= htmlspecialchars($item["name"]) ?>">
                                </div>

                                <div class="cart-item__info">
                                    <h3><?= htmlspecialchars($item["name"]) ?></h3>
                                    <p><?= number_format($item["price"], 0, "", " ") ?> сум за 1 шт.</p>
                                </div>

                                <form action="config/update_cart.php" method="post" class="quantity-form">
                                    <input type="hidden" name="product_id" value="<?= $item["product_id"] ?>">

                                    <button type="submit" name="action" value="minus">−</button>
                                    <span><?= $item["quantity"] ?></span>
                                    <button type="submit" name="action" value="plus">+</button>
                                </form>

                                <strong class="cart-item__price">
                                    <?= number_format($item["price"] * $item["quantity"], 0, "", " ") ?> сум
                                </strong>

                                <form action="config/remove_from_cart.php" method="post">
                                    <input type="hidden" name="product_id" value="<?= $item["product_id"] ?>">
                                    <button type="submit" class="remove-btn">Удалить</button>
                                </form>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <aside class="cart-summary">
                        <h2>Итого</h2>

                        <div class="summary-row">
                            <span>Товары</span>
                            <strong><?= count($cart) ?></strong>
                        </div>

                        <div class="summary-row">
                            <span>Сумма заказа</span>
                            <strong><?= number_format($total, 0, "", " ") ?> сум</strong>
                        </div>

                        <div class="summary-total">
                            <span>К оплате</span>
                            <strong><?= number_format($total, 0, "", " ") ?> сум</strong>
                        </div>

                        <a href="checkout.php" class="btn btn--primary summary-btn">Оформить заказ</a>
                        <a href="menu.php" class="summary-link">Продолжить выбор</a>
                    </aside>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <a href="index.php" class="logo logo--footer">EVOS</a>
        <p>© <?= date("Y") ?> EVOS. Корпоративный веб-сайт ресторана.</p>
    </div>
</footer>

<script src="js/cart.js"></script>

</body>
</html>