<?php
session_start();
require_once "config/db.php";

$stmt = $pdo->query("
    SELECT id, name, price, image, description
    FROM products
    ORDER BY id DESC
    LIMIT 4
");

$popularProducts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVOS - корпоративный сайт ресторана</title>

    <link rel="stylesheet" href="styles/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <a href="index.php" class="logo">EVOS</a>

        <nav class="nav" id="nav">
            <a href="index.php" class="nav__link active">Главная</a>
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

        <button class="burger" id="burger" aria-label="Открыть меню">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__content">
                <span class="hero__label">Быстро. Вкусно. Удобно.</span>
                <h1>Фирменный сайт ресторана EVOS для онлайн-заказов</h1>
                <p>
                    Выбирайте блюда, смотрите акции и оформляйте заказ напрямую,
                    без перехода на сторонние сервисы.
                </p>
                <div class="hero__actions">
                    <a href="menu.php" class="btn btn--primary">Сделать заказ</a>
                    <a href="#about" class="btn btn--outline">О компании</a>
                </div>
            </div>

            <div class="hero__card">
                <div class="hero__image">
                    <img src="images/hero-img.jpg" alt="Блюда EVOS">
                </div>
                <div class="hero__badge">
                    <strong>15-30%</strong>
                    <span>экономия без комиссий агрегаторов</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section about" id="about">
        <div class="container about__inner">
            <div class="section__heading">
                <span>О компании</span>
                <h2>EVOS - узнаваемая сеть быстрого питания</h2>
            </div>

            <p>
                EVOS ориентируется на клиентов, которым важно быстро получить
                готовую еду без лишнего ожидания. Сайт объединяет меню, акции,
                корзину и оформление заказа в одной цифровой среде компании.
            </p>

            <div class="features">
                <div class="feature">
                    <h3>Быстрый выбор</h3>
                    <p>Меню и популярные блюда доступны с главной страницы.</p>
                </div>
                <div class="feature">
                    <h3>Прямой заказ</h3>
                    <p>Пользователь оформляет заказ внутри сайта EVOS.</p>
                </div>
                <div class="feature">
                    <h3>Единый стиль</h3>
                    <p>Интерфейс выдержан в фирменных зелёно-белых цветах.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section products">
        <div class="container">
            <div class="section__top">
                <div class="section__heading">
                    <span>Меню</span>
                    <h2>Популярные блюда</h2>
                </div>
                <a href="menu.php" class="section__link">Смотреть всё меню</a>
            </div>

            <div class="product-grid">
                <?php foreach ($popularProducts as $product): ?>
                    <article class="product-card">
                        <div class="product-card__image">
                            <img src="<?= htmlspecialchars($product["image"]) ?>" alt="<?= htmlspecialchars($product["name"]) ?>">
                        </div>

                        <div class="product-card__body">
                            <h3><?= htmlspecialchars($product["name"]) ?></h3>
                            <p><?= htmlspecialchars($product["description"]) ?></p>

                            <div class="product-card__bottom">
                                <strong><?= number_format($product["price"], 0, "", " ") ?> сум</strong>

                                <form action="config/add_to_cart.php" method="post">
                                    <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
                                    <button class="btn btn--small" type="submit">
                                        В корзину
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section promotions">
        <div class="container">
            <div class="section__heading">
                <span>Акции</span>
                <h2>Акции недели</h2>
            </div>

            <div class="promo-grid">
                <div class="promo-card">
                    <span class="promo-card__tag">Комбо</span>
                    <h3>Лаваш + картофель фри + напиток</h3>
                    <p>Готовое решение для быстрого обеда по выгодной цене.</p>
                    <a href="promotions.php">Подробнее</a>
                </div>

                <div class="promo-card promo-card--dark">
                    <span class="promo-card__tag">Новинка</span>
                    <h3>Новые фирменные соусы EVOS</h3>
                    <p>Добавьте к заказу соус и сделайте вкус блюда ярче.</p>
                    <a href="promotions.php">Подробнее</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section locations">
        <div class="container locations__inner">
            <div>
                <div class="section__heading">
                    <span>Рестораны</span>
                    <h2>Найдите ближайший EVOS</h2>
                </div>
                <p>
                    Откройте карту, чтобы посмотреть расположение ресторанов EVOS в Ташкенте
                    и выбрать удобную точку.
                </p>
                <a href="contacts.php" class="btn btn--primary">Посмотреть контакты</a>
            </div>

            <div class="map-box">
                <iframe
                    src="https://yandex.ru/map-widget/v1/?ll=69.2401%2C41.2995&z=11"
                    width="100%"
                    height="100%"
                    frameborder="0"
                    allowfullscreen="true"
                    style="border:0;">
                </iframe>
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

<script>
    const burger = document.getElementById('burger');
    const nav = document.getElementById('nav');

    if (burger && nav) {
        burger.addEventListener('click', () => {
            nav.classList.toggle('nav--open');
            burger.classList.toggle('burger--active');
        });
    }
</script>

</body>
</html>