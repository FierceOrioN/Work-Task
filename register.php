<?php
session_start();

// Имитация базы данных пользователей
$users = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Проверка уникальности
    foreach ($users as $user) {
        if ($user['phone'] === $phone || $user['email'] === $email) {
            $error = "Телефон или почта уже заняты.";
            break;
        }
    }

    // Проверка совпадения паролей
    if ($password !== $confirm_password) {
        $error = "Пароли не совпадают.";
    }

    // Если ошибок нет, сохраняем пользователя
    if (!isset($error)) {
        $users[] = [
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        $success_message = "Регистрация прошла успешно!";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
</head>
<body>
    <h2>Форма регистрации</h2>
    <?php if (isset($error)): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>
    <?php if (isset($success_message)): ?>
        <p style="color: green;"><?= $success_message ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <label for="name">Имя:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="phone">Телефон:</label><br>
        <input type="text" id="phone" name="phone" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Пароль:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <label for="confirm_password">Повторите пароль:</label><br>
        <input type="password" id="confirm_password" name="confirm_password" required><br><br>

        <input type="submit" value="Зарегистрироваться">
    </form>
    <p><a href="login.php">Уже есть аккаунт? Авторизуйтесь.</a></p>
</body>
</html>