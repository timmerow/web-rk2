<?php
require __DIR__ . '/app.php';
if (!isset($_SESSION['user_id'])) {
    $_SESSION['open_login'] = 'Войдите, чтобы открыть список покупок.';
    header('Location: index.php#login');
    exit;
}

$title = 'Список покупок';
$page = 'list';
$query = db()->prepare(
    'SELECT products.* FROM shopping_list
     JOIN products ON products.id = shopping_list.product_id
     WHERE shopping_list.user_id = ? ORDER BY products.name'
);
$query->execute([$_SESSION['user_id']]);
$products = $query->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/header.php';
?>
<div class="page-heading">
    <h1>Список покупок</h1>
    <a href="shop.php">Перейти в магазин</a>
</div>
<?php if (!$products): ?>
    <p>Список пока пуст. Чай можно добавить со страницы товара.</p>
<?php else: ?>
    <ul class="purchase-list">
        <?php foreach ($products as $product): ?>
            <li>
                <a class="catalog-item" href="product.php?id=<?= $product['id'] ?>">
                    <?php productPhoto($product); ?>
                    <span><?= e($product['name']) ?><small><?= price($product['price']) ?></small></span>
                </a>
                <form method="post" action="action.php">
                    <?php csrfField(); ?>
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button class="outline" type="submit" name="action" value="remove">Убрать</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
