<?php
require __DIR__ . '/app.php';
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$title = 'Регистрация';
$page = 'register';
$email = $_SESSION['register_email'] ?? '';
unset($_SESSION['register_email']);
require __DIR__ . '/header.php';
?>
<section class="narrow">
    <h1>Создать аккаунт</h1>
    <form class="stack" action="action.php" method="post">
        <?php csrfField(); ?>
        <label>Эл. почта
            <input type="email" name="email" autocomplete="username" maxlength="254" value="<?= e($email) ?>" required>
        </label>
        <label>Пароль
            <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required>
        </label>
        <p class="form-hint">Минимум 8 символов.</p>
        <button class="button" type="submit" name="action" value="register">Зарегистрироваться</button>
    </form>
</section>
<?php require __DIR__ . '/footer.php'; ?>
