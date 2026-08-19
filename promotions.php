<?php
session_start();

$promotions = [
    [
        "title" => "Комбо Лаваш",
        "description" => "Лаваш с говядиной, картофель фри и напиток по выгодной цене.",
        "date" => "Действует до 30 июня",
        "image" => "images/lavash-combo.png"
    ],
    [
        "title" => "Комбо Шаурма",
        "description" => "Шаурма, картофель фри и напиток по выгодой цене",
        "date" => "Действует до 15 июля",
        "image" => "images/shaurma-combo.png"
    ],
    [
        "title" => "1 + 1",
        "description" => "Картофель по деревенски и картофель фри по цене одного",
        "date" => "Действует до 10 июля",
        "image" => "images/one plus one.png"
    ],
    [
        "title" => "Семейный набор",
        "description" => "Набор из нескольких блюд для компании или семейного обеда.",
        "date" => "Действует до 25 июля",
        "image" => "images/family-set.png"
    ]
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Акции EVOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/promotions.css">
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <a href="index.php" class="logo">EVOS</a>

        <nav class="nav" id="nav">
            <a href="index.php" class="nav__link">Главная</a>
            <a href="menu.php" class="nav__link">Меню</a>
            <a href="promotions.php" class="nav__link active">Акции</a>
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
    <section class="promotions-hero">
        <div class="container">
            <span class="page-label">Специальные предложения</span>
            <h1>Акции EVOS</h1>
            <p>
                Актуальные скидки, специальные предложения и выгодные комбо-наборы, доступные для заказа прямо сейчас
            </p>
        </div>
    </section>

    <section class="promotions-page">
        <div class="container">
            <div class="promotions-grid">
                <?php foreach ($promotions as $promo): ?>
                    <article class="promotion-card">
                        <div class="promotion-card__image">
                            <img src="<?= htmlspecialchars($promo["image"]) ?>" alt="<?= htmlspecialchars($promo["title"]) ?>">
                        </div>

                        <div class="promotion-card__content">
                            <span class="promotion-card__date"><?= htmlspecialchars($promo["date"]) ?></span>
                            <h3><?= htmlspecialchars($promo["title"]) ?></h3>
                            <p><?= htmlspecialchars($promo["description"]) ?></p>
                            <a href="menu.php" class="btn btn--primary">Перейти к меню</a>
                        </div>
                    </article>
                <?php endforeach; ?>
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

<script src="js/cart.js"></script>

</body>
</html>