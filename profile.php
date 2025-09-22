<?php
session_start();

// Массив имитирующий "базу данных" пользователей
$users = [
    [
        'name' => 'Иван',
        'phone' => '1234567890',
        'email' => 'ivan@example.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT) // заготовленный хэш пароля
    ],
];

// Проверка авторизации
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: index.php'); // перенаправление на главную страницу
    exit;
}

// Поиск текущего пользователя в массиве "базы данных"
$current_user = null;
foreach ($users as $user) {
    if ($user['name'] === $_SESSION['username']) {
        $current_user = $user;
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = $_POST['name'] ?? $current_user['name'];
    $new_phone = $_POST['phone'] ?? $current_user['phone'];
    $new_email = $_POST['email'] ?? $current_user['email'];
    $new_password = $_POST['password'] ?? null;
    $confirm_password = $_POST['confirm_password'] ?? null;

    // Валидация уникальности телефона и email
    foreach ($users as $user) {
        if (($user['phone'] === $new_phone || $user['email'] === $new_email) && $user['name'] !== $current_user['name']) {
            $error = "Телефон или почта уже заняты.";
            break;
        }
    }

    // Валидация паролей
    if ($new_password && $new_password !== $confirm_password) {
        $error = "Пароли не совпадают.";
    }

    // Если ошибок нет, сохраняем изменения
    if (!isset($error)) {
        $current_user['name'] = $new_name;
        $current_user['phone'] = $new_phone;
        $current_user['email'] = $new_email;

        if ($new_password) {
            $current_user['password'] = password_hash($new_password, PASSWORD_DEFAULT);
        }

        $success_message = "Данные успешно обновлены!";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль пользователя</title>
</head>
<body>
    <h2>Профиль пользователя</h2>

    <?php if (isset($error)): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (isset($success_message)): ?>
        <p style="color: green;"><?= htmlspecialchars($success_message) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">Имя:</label><br>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($current_user['name']) ?>" required><br><br>

        <label for="phone">Телефон:</label><br>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($current_user['phone']) ?>" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($current_user['email']) ?>" required><br><br>

        <label for="password">Новый пароль:</label><br>
        <input type="password" id="password" name="password"><br><br>

        <label for="confirm_password">Подтвердите новый пароль:</label><br>
        <input type="password" id="confirm_password" name="confirm_password"><br><br>

        <input type="submit" value="Сохранить изменения">
    </form>

    <p><a href="logout.php">Выйти</a></p>
</body>
</html>