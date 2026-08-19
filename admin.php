<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_role"] ?? "") !== "admin") {
    header("Location: login.php");
    exit;
}

$tab = $_GET["tab"] ?? "orders";
$status = $_GET["status"] ?? "active";

$orderStatus = $status === "completed" ? "completed" : "new";

$stmt = $pdo->prepare("SELECT * FROM orders WHERE status = ? ORDER BY id DESC");
$stmt->execute([$orderStatus]);
$orders = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();

$editProduct = null;

if (isset($_GET["edit"])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET["edit"]]);
    $editProduct = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель EVOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/admin.css">
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <a href="index.php" class="logo">EVOS</a>

        <nav class="nav" id="nav">
            <a href="index.php" class="nav__link">Главная</a>
            <a href="menu.php" class="nav__link">Меню</a>
            <a href="cart.php" class="nav__link nav__cart">Корзина</a>
            <a href="admin.php" class="nav__link active">Админ-панель</a>
            <a href="config/logout.php" class="nav__link nav__profile">Выйти</a>
        </nav>

        <button class="burger" id="burger">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main class="admin-page">
    <div class="container">
        <span class="page-label">Управление сайтом</span>
        <h1>Админ-панель</h1>

        <div class="admin-tabs">
            <a href="admin.php?tab=orders" class="<?= $tab === 'orders' ? 'active' : '' ?>">Заказы</a>
            <a href="admin.php?tab=menu" class="<?= $tab === 'menu' ? 'active' : '' ?>">Меню</a>
        </div>

        <?php if ($tab === "orders"): ?>
            <div class="admin-subtabs">
                <a href="admin.php?tab=orders&status=active" class="<?= $status !== 'completed' ? 'active' : '' ?>">Активные</a>
                <a href="admin.php?tab=orders&status=completed" class="<?= $status === 'completed' ? 'active' : '' ?>">Завершенные</a>
            </div>

            <div class="admin-list">
                <?php if (empty($orders)): ?>
                    <div class="admin-empty">Заказов пока нет.</div>
                <?php endif; ?>

                <?php foreach ($orders as $order): ?>
                    <article class="order-card">
                        <div>
                            <h3>Заказ №<?= $order["id"] ?></h3>
                            <p><b>Клиент:</b> <?= htmlspecialchars($order["name"]) ?></p>
                            <p><b>Телефон:</b> <?= htmlspecialchars($order["phone"]) ?></p>
                            <p><b>Адрес:</b> <?= htmlspecialchars($order["address"]) ?></p>
                            <p><b>Комментарий:</b> <?= htmlspecialchars($order["comment"] ?: "Без комментария") ?></p>
                            <p><b>Состав заказа:</b></p>
                            <pre><?= htmlspecialchars($order["order_details"]) ?></pre>
                            <p><b>Сумма:</b> <?= number_format($order["total_price"], 0, "", " ") ?> сум</p>
                        </div>

                        <?php if ($order["status"] === "new"): ?>
                            <form action="config/complete_order.php" method="post">
                                <input type="hidden" name="order_id" value="<?= $order["id"] ?>">
                                <button type="submit" class="btn btn--primary">Завершить заказ</button>
                            </form>
                        <?php else: ?>
                            <span class="completed-label">Завершен</span>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($tab === "menu"): ?>
            <section class="admin-form-section">
                <h2><?= $editProduct ? "Редактировать блюдо" : "Добавить новое блюдо" ?></h2>

                <form action="config/save_product.php" method="post" class="admin-form">
                    <?php if ($editProduct): ?>
                        <input type="hidden" name="id" value="<?= $editProduct["id"] ?>">
                    <?php endif; ?>

                    <input type="text" name="name" placeholder="Название блюда" required value="<?= htmlspecialchars($editProduct["name"] ?? "") ?>">
                    <input type="text" name="category" placeholder="Категория" required value="<?= htmlspecialchars($editProduct["category"] ?? "") ?>">
                    <input type="number" name="price" placeholder="Цена" required value="<?= htmlspecialchars($editProduct["price"] ?? "") ?>">
                    <input type="text" name="image" placeholder="Путь к фото, например images/lavash.png" required value="<?= htmlspecialchars($editProduct["image"] ?? "") ?>">
                    <textarea name="description" placeholder="Описание блюда"><?= htmlspecialchars($editProduct["description"] ?? "") ?></textarea>

                    <button type="submit" class="btn btn--primary">
                        <?= $editProduct ? "Сохранить изменения" : "Добавить блюдо" ?>
                    </button>

                    <?php if ($editProduct): ?>
                        <a href="admin.php?tab=menu" class="admin-cancel">Отмена</a>
                    <?php endif; ?>
                </form>
            </section>

            <div class="admin-products">
                <?php foreach ($products as $product): ?>
                    <article class="admin-product-card">
                        <img src="<?= htmlspecialchars($product["image"]) ?>" alt="<?= htmlspecialchars($product["name"]) ?>">

                        <div>
                            <span><?= htmlspecialchars($product["category"]) ?></span>
                            <h3><?= htmlspecialchars($product["name"]) ?></h3>
                            <p><?= htmlspecialchars($product["description"]) ?></p>
                            <strong><?= number_format($product["price"], 0, "", " ") ?> сум</strong>
                        </div>

                        <div class="admin-actions">
                            <a href="admin.php?tab=menu&edit=<?= $product["id"] ?>" class="edit-btn">Изменить</a>

                            <form action="config/delete_product.php" method="post" onsubmit="return confirm('Удалить блюдо?');">
                                <input type="hidden" name="id" value="<?= $product["id"] ?>">
                                <button type="submit" class="delete-btn">Удалить</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<script src="js/cart.js"></script>

</body>
</html>