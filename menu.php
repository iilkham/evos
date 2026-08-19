<?php
    session_start();
    require_once "config/db.php";

    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll();

    $categoryStmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
    $dbCategories = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);
    $categories = array_merge(["Все"], $dbCategories);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Меню EVOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/menu.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <a href="index.php" class="logo">EVOS</a>

        <nav class="nav" id="nav">
            <a href="index.php" class="nav__link">Главная</a>
            <a href="menu.php" class="nav__link active">Меню</a>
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
    <section class="menu-hero">
        <div class="container">
            <span class="page-label">Меню ресторана</span>
            <h1>Выберите блюдо и добавьте его в корзину</h1>
            <p>Выберите подходящие блюда из ассортимента, добавьте их в корзину и оформите заказ онлайн в несколько шагов.</p>
        </div>
    </section>

    <section class="menu-section">
        <div class="container">
            <div class="menu-tools">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Поиск блюда">
                </div>

                <div class="category-list">
                    <?php foreach ($categories as $category): ?>
                        <button class="category-btn <?= $category === 'Все' ? 'active' : '' ?>" data-category="<?= htmlspecialchars($category) ?>">
                            <?= htmlspecialchars($category) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="menu-grid" id="menuGrid">
                <?php foreach ($products as $product): ?>
                    <article class="menu-card"
                             data-name="<?= htmlspecialchars(mb_strtolower($product["name"])) ?>"
                             data-category="<?= htmlspecialchars($product["category"]) ?>">
                        <div class="menu-card__image">
                            <img src="<?= htmlspecialchars($product["image"]) ?>" alt="<?= htmlspecialchars($product["name"]) ?>">
                        </div>

                        <div class="menu-card__content">
                            <span class="menu-card__category"><?= htmlspecialchars($product["category"]) ?></span>
                            <h3><?= htmlspecialchars($product["name"]) ?></h3>
                            <p><?= htmlspecialchars($product["description"]) ?></p>

                            <div class="menu-card__bottom">
                                <strong><?= number_format($product["price"], 0, "", " ") ?> сум</strong>

                                <form action="config/add_to_cart.php" method="post">
                                    <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
                                    <button type="submit" class="btn btn--small">В корзину</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="empty-message" id="emptyMessage">
                Блюда по вашему запросу не найдены.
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

<script src="js/menu.js"></script>

</body>
</html>