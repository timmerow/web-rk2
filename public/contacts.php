<?php
require __DIR__ . '/app.php';
$title = 'Контакты';
$page = 'contacts';
$draft = $_SESSION['feedback_draft'] ?? [];
unset($_SESSION['feedback_draft']);
require __DIR__ . '/header.php';
?>
<section class="narrow">
    <h1>Контакты</h1>
    <p>Почта магазина: <a href="mailto:tea@example.com">tea@example.com</a> (учебный адрес).</p>
    <h2>Обратная связь</h2>
    <?php if (isset($_SESSION['user_id'])): ?>
        <form class="stack" action="action.php" method="post">
            <?php csrfField(); ?>
            <label>Тема <input name="subject" maxlength="100" value="<?= e($draft['subject'] ?? '') ?>" required></label>
            <label>Сообщение <textarea name="message" rows="5" maxlength="2000" required><?= e($draft['message'] ?? '') ?></textarea></label>
            <button type="submit" class="button" name="action" value="feedback">Отправить</button>
        </form>
    <?php else: ?>
        <p><a href="#login" data-open-login>Войдите</a>, чтобы отправить сообщение о магазине или задать вопрос о чае.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
