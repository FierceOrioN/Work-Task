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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = $_POST['identifier']; // телефон или email
    $password = $_POST['password'];
    $captcha_response = $_POST['captcha'];

    // Проверка Yandex Captcha
    $secret_key = 'ysc2_8LkyK8Tr8BLchBK6bbCSXikc9AImc7Ttt2GM8bf9a948a3a8'; // используйте ваш секретный ключ сервера
    $captcha_url = "https://api.yandex.net/captcha/v1/check?secret={$secret_key}&response={$captcha_response}";

    // Выполняем запрос к Yandex Captcha
    $response = file_get_contents($captcha_url);
    
    if ($response === FALSE) {
        die("Ошибка при проверке капчи.");
    }

    $response_data = json_decode($response, true);

    if ($response_data['status'] !== 'ok') {
        $error = "Капча неверна.";
    } else {
        foreach ($users as $user) {
            if (($user['phone'] === $identifier || $user['email'] === $identifier) && password_verify($password, $user['password'])) {
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $user['name'];
                header('Location: profile.php');
                exit;
            }
        }
        $error = "Неправильный телефон/Email или пароль.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
    <script src="https://captcha.yandex.ru/js/api.js" async defer></script>
</head>
<body>
    <h2>Форма авторизации</h2>
    
    <?php if (isset($error)): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>


    <script>
    function onCaptchaSuccess(response) {
        document.getElementById('captchaResponse').value = response;
    }
    </script>


    <form method="POST" action="">
        <label for="identifier">Телефон или Email:</label><br>
        <input type="text" id="identifier" name="identifier" required><br><br>

        <label for="password">Пароль:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <!-- Yandex Captcha -->
        <div class="y-captcha" data-sitekey="ysc1_8LkyK8Tr8BLchBK6bbCSEGeMeGT4QbMZGQLVkNeOc75d659e"></div>

        <input type="submit" value="Авторизоваться">
    </form>
</body>
</html>