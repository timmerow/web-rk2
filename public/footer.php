<?php
if (!isset($page)) {
    http_response_code(404);
    exit;
}
?>
</main>
<footer id="footer" class="site-footer">
    <div class="wrap footer-inner">
        <span>© <?= date('Y') ?> Чайный лист · Учебный магазин</span>
        <a href="contacts.php">Контакты и обратная связь</a>
        <a href="mailto:tea@example.com">tea@example.com</a>
    </div>
</footer>
</body>
</html>
