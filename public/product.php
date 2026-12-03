<?php
require __DIR__ . '/app.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$query = db()->prepare('SELECT * FROM products WHERE id = ?');
$query->execute([$id]);
$product = $query->fetch(PDO::FETCH_ASSOC);
$page = 'shop';
$title = $product ? $product['name'] : 'Товар не найден';
if (!$product) {
    http_response_code(404);
}
require __DIR__ . '/header.php';
?>
<p class="back"><a href="shop.php">Вернуться в магазин</a></p>
<?php if (!$product): ?>
    <h1>Товар не найден</h1>
<?php else: ?>
    <article class="product">
        <?php productPhoto($product); ?>
        <div class="product-info">
            <p class="eyebrow"><?= e($product['category']) ?></p>
            <h1><?= e($product['name']) ?></h1>
            <p><?= e($product['description']) ?></p>
            <dl class="specs">
                <div><dt>Происхождение</dt><dd><?= e($product['origin']) ?></dd></div>
                <div><dt>Вес упаковки</dt><dd><?= $product['weight'] ?> г</dd></div>
                <div><dt>Температура воды</dt><dd><?= $product['temperature'] ?> °C</dd></div>
                <div><dt>Время заваривания</dt><dd><?= e($product['steeping']) ?></dd></div>
            </dl>
            <p><strong class="product-price"><?= price($product['price']) ?></strong>
                <span class="stock">В наличии <?= $product['stock'] ?> уп.</span></p>
            <?php if (isset($_SESSION['user_id']) && $product['stock'] > 0): ?>
                <form method="post" action="action.php">
                    <?php csrfField(); ?>
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button class="button" type="submit" name="action" value="add">Добавить в список покупок</button>
                </form>
            <?php elseif (!isset($_SESSION['user_id'])): ?>
                <a href="#login" data-open-login>Войти, чтобы добавить в список</a>
            <?php endif; ?>
        </div>
    </article>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
