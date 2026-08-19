<?php
session_start();

$error = $_SESSION["login_error"] ?? "";
unset($_SESSION["login_error"]);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход EVOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/auth.css">
</head>
<body>

<main class="auth-page">
    <form action="config/login_process.php" method="post" class="auth-card">
        <a href="index.php" class="logo auth-logo">EVOS</a>
        <h1>Вход</h1>
        <p>Войдите в аккаунт, чтобы пользоваться корзиной и оформлять заказы.</p>

        <?php if ($error): ?>
            <div class="auth-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <label>
            Email
            <input type="email" name="email" required>
        </label>

        <label>
            Пароль
            <input type="password" name="password" required>
        </label>

        <button type="submit" class="btn btn--primary auth-btn">Войти</button>

        <span class="auth-link">
            Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
        </span>
    </form>
</main>

</body>
</html>