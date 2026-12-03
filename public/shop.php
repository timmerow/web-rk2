<?php
require __DIR__ . '/app.php';
$title = 'Магазин';
$page = 'shop';
$products = db()->query('SELECT * FROM products ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/header.php';
?>
<div class="page-heading">
    <h1>Магазин</h1>
    <p>Нажмите на название чая, чтобы посмотреть характеристики и наличие.</p>
</div>
<div class="table-wrap">
    <table class="catalog" aria-label="Ассортимент магазина">
        <thead><tr><th scope="col">Чай</th><th scope="col">Краткое описание</th><th scope="col">Цена за 50 г</th></tr></thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <th scope="row">
                        <a class="catalog-item" href="product.php?id=<?= $product['id'] ?>">
                            <?php productPhoto($product); ?>
                            <span><?= e($product['name']) ?><small><?= e($product['category']) ?></small></span>
                        </a>
                    </th>
                    <td><?= e($product['summary']) ?></td>
                    <td class="price"><?= price($product['price']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/footer.php'; ?>
