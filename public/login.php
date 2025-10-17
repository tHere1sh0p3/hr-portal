<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    // Поиск пользователя по логину или email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: cabinet.php');
        exit;
    } else {
        $error = "Неверные учетные данные!";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат авторизации</title>
</head>
<body>
    <div class="container">
        <?php if (isset($error)): ?>
            <div class="error"><?= $error ?></div>
            <a href="login.html">Попробовать снова</a>
        <?php else: ?>
            <div>Успешный вход! Перенаправление...</div>
        <?php endif; ?>
    </div>
</body>
</html>