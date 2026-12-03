<?php
require __DIR__ . '/app.php';

function go(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function formText(string $key): string
{
    return filter_input(INPUT_POST, $key) ?? '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}
if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], formText('csrf'))) {
    http_response_code(403);
    exit('Обновите страницу и отправьте форму ещё раз.');
}

$action = formText('action');
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'login' || $action === 'register') {
    if ($userId !== null) {
        go('index.php');
    }

    $email = strtolower(trim(formText('email')));
    $password = formText('password');
    $validPassword = strlen($password) <= 72 && !str_contains($password, "\0");

    if ($action === 'register') {
        $_SESSION['register_email'] = substr($email, 0, 254);
        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['notice'] = 'Введите действительный адрес электронной почты.';
            go('register.php');
        }
        if (mb_strlen($password) < 8 || !$validPassword) {
            $_SESSION['notice'] = 'Пароль должен содержать минимум 8 символов и занимать не более 72 байт.';
            go('register.php');
        }
        $query = db()->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?) ON CONFLICT(email) DO NOTHING');
        $query->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
        if ($query->rowCount() === 0) {
            $_SESSION['notice'] = 'Аккаунт с таким адресом уже существует.';
            go('register.php');
        }
        $userId = (int) db()->lastInsertId();
        unset($_SESSION['register_email']);
    } else {
        $query = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $query->execute([$email]);
        $user = $query->fetch(PDO::FETCH_ASSOC);
        if (!$user || !$validPassword || !password_verify($password, $user['password_hash'])) {
            $_SESSION['open_login'] = 'Неверная почта или пароль.';
            go('index.php#login');
        }
        $userId = $user['id'];
    }

    session_regenerate_id(true);
    $_SESSION = ['user_id' => $userId];
    go('index.php');
}

if ($userId === null) {
    $_SESSION['open_login'] = 'Сначала войдите в аккаунт.';
    go('index.php#login');
}

switch ($action) {
    case 'logout':
        $_SESSION = [];
        session_regenerate_id(true);
        go('index.php');

    case 'add':
        $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $query = db()->prepare(
            'INSERT INTO shopping_list (user_id, product_id)
             SELECT ?, id FROM products WHERE id = ? AND stock > 0
             ON CONFLICT(user_id, product_id) DO NOTHING'
        );
        $query->execute([$userId, $id]);
        go('list.php');

    case 'remove':
        $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $query = db()->prepare('DELETE FROM shopping_list WHERE user_id = ? AND product_id = ?');
        $query->execute([$userId, $id]);
        go('list.php');

    case 'feedback':
        $subject = trim(formText('subject'));
        $message = trim(formText('message'));
        if ($subject === '' || $message === '' || mb_strlen($subject) > 100 || mb_strlen($message) > 2000) {
            $_SESSION['feedback_draft'] = [
                'subject' => mb_substr($subject, 0, 100),
                'message' => mb_substr($message, 0, 2000),
            ];
            $_SESSION['notice'] = 'Заполните тему и сообщение. Лимит темы — 100 символов, сообщения — 2000.';
            go('contacts.php');
        }
        $query = db()->prepare('INSERT INTO feedback (user_id, subject, message) VALUES (?, ?, ?)');
        $query->execute([$userId, $subject, $message]);
        $_SESSION['notice'] = 'Сообщение отправлено.';
        go('contacts.php');
}

http_response_code(400);
