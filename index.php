<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// База данных в виде файла JSON
$db_file = 'users.json';
$message = '';
$error = '';

// Создаем файл базы данных, если его нет
if (!file_exists($db_file)) {
    file_put_contents($db_file, json_encode([]));
}

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля.';
    } elseif (strlen($username) < 3) {
        $error = 'Имя пользователя должно быть не менее 3 символов.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов.';
    } else {
        // Читаем текущих пользователей из нашей текстовой базы данных
        $users = json_decode(file_get_contents($db_file), true);
        if (!is_array($users)) { $users = []; }

        // Проверяем, занят ли логин
        $user_exists = false;
        foreach ($users as $user) {
            if (strtolower($user['username']) === strtolower($username)) {
                $user_exists = true;
                break;
            }
        }

        if ($user_exists) {
            $error = 'Это имя пользователя уже занято.';
        } else {
            // Безопасное хеширование пароля (как и требовалось)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Добавляем нового пользователя
            $users[] = [
                'username' => $username,
                'password' => $hashed_password,
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Сохраняем обновленную базу данных обратно в файл
            file_put_contents($db_file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            $message = 'Регистрация успешно завершена!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация пользователей</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .register-container {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }
        .input-group {
            margin-bottom: 15px;
        }
        .input-group label {
            display: block;
            margin-bottom: 5px;
            color: #666;
        }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            font-size: 14px;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Регистрация</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="input-group">
            <label for="username">Имя пользователя</label>
            <input type="text" id="username" name="username" required 
                   value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        </div>
        
        <div class="input-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn">Зарегистрироваться</button>
    </form>
</div>

</body>
</html>