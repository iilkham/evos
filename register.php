<?php
session_start();

$error = $_SESSION["register_error"] ?? "";
unset($_SESSION["register_error"]);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация EVOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/auth.css">
</head>
<body>

<main class="auth-page">
    <form action="config/register_process.php" method="post" class="auth-card">
        <a href="index.php" class="logo auth-logo">EVOS</a>
        <h1>Регистрация</h1>
        <p>Создайте аккаунт, чтобы добавлять блюда в корзину и оформлять заказ.</p>

        <?php if ($error): ?>
            <div class="auth-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <label>
            Имя
            <input type="text" name="name" required>
        </label>

        <label>
            Email
            <input type="email" name="email" required>
        </label>

        <label>
            Пароль
            <input type="password" name="password" required minlength="6">
        </label>

        <button type="submit" class="btn btn--primary auth-btn">Зарегистрироваться</button>

        <span class="auth-link">
            Уже есть аккаунт? <a href="login.php">Войти</a>
        </span>
    </form>
</main>

</body>
</html>