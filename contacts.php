<?php
session_start();

$branches = [
    [
        "name" => "EVOS Чиланзар",
        "address" => "г. Ташкент, Чиланзарский район",
        "phone" => "+998 71 200 12 12",
        "time" => "09:00 - 23:00"
    ],
    [
        "name" => "EVOS Юнусабад",
        "address" => "г. Ташкент, Юнусабадский район",
        "phone" => "+998 71 200 12 12",
        "time" => "09:00 - 23:00"
    ],
    [
        "name" => "EVOS Мирзо-Улугбек",
        "address" => "г. Ташкент, Мирзо-Улугбекский район",
        "phone" => "+998 71 200 12 12",
        "time" => "09:00 - 23:00"
    ]
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты EVOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/contacts.css">
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <a href="index.php" class="logo">EVOS</a>

        <nav class="nav" id="nav">
            <a href="index.php" class="nav__link">Главная</a>
            <a href="menu.php" class="nav__link">Меню</a>
            <a href="promotions.php" class="nav__link">Акции</a>
            <a href="contacts.php" class="nav__link active">Контакты</a>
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
    <section class="contacts-hero">
        <div class="container">
            <span class="page-label">Связь с рестораном</span>
            <h1>Контакты EVOS</h1>
            <p>
                Найдите ближайший ресторан EVOS, уточните режим работы и свяжитесь с нами удобным способом.
            </p>
        </div>
    </section>

    <section class="contacts-page">
        <div class="container contacts-layout">
            <div class="contacts-info">
                <h2>Основная информация</h2>

                <div class="info-card">
                    <span>Телефон</span>
                    <strong>+998 71 200 12 12</strong>
                </div>

                <div class="info-card">
                    <span>Email</span>
                    <strong>info@evos.uz</strong>
                </div>

                <div class="info-card">
                    <span>Режим работы</span>
                    <strong>Ежедневно с 09:00 до 23:00</strong>
                </div>

                <div class="info-card">
                    <span>Адрес</span>
                    <strong>г. Ташкент, Республика Узбекистан</strong>
                </div>
            </div>

            <form action="#" method="post" class="contact-form">
                <h2>Обратная связь</h2>

                <label>
                    Имя
                    <input type="text" name="name" placeholder="Введите имя" required>
                </label>

                <label>
                    Телефон
                    <input type="tel" name="phone" placeholder="+998 90 123 45 67" required>
                </label>

                <label>
                    Сообщение
                    <textarea name="message" placeholder="Напишите ваш вопрос или отзыв" required></textarea>
                </label>

                <button type="submit" class="btn btn--primary">Отправить сообщение</button>
            </form>
        </div>
    </section>

    <section class="branches-section">
        <div class="container">
            <div class="section__heading">
                <span>Филиалы</span>
                <h2>Ближайшие рестораны</h2>
            </div>

            <div class="branches-grid">
                <?php foreach ($branches as $branch): ?>
                    <article class="branch-card">
                        <h3><?= htmlspecialchars($branch["name"]) ?></h3>
                        <p><b>Адрес:</b> <?= htmlspecialchars($branch["address"]) ?></p>
                        <p><b>Телефон:</b> <?= htmlspecialchars($branch["phone"]) ?></p>
                        <p><b>Время работы:</b> <?= htmlspecialchars($branch["time"]) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="map-section">
        <div class="container">
            <div class="map-large">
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

<script src="js/cart.js"></script>

</body>
</html>