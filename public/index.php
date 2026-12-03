<?php
require __DIR__ . '/app.php';
$title = 'Главная';
$page = 'home';
$products = db()->query('SELECT id, name, photo, category, summary FROM products ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/header.php';
?>
<section class="hero" id="about">
    <div class="hero-copy">
        <p class="eyebrow">Магазин листового чая</p>
        <h1>Чайный лист</h1>
        <p>Зелёный и чёрный чай, улун и ройбуш. Все сорта продаются по 50 граммов. В магазине можно сравнить вкус и цену, а на странице каждого чая посмотреть, как его заваривать.</p>
        <a class="button" href="shop.php">Смотреть магазин</a>
    </div>
    <div class="slideshow" data-slideshow>
        <div aria-live="polite">
            <?php foreach ($products as $index => $product): ?>
                <figure data-slide <?= $index === 0 ? '' : 'hidden' ?>>
                    <?php productPhoto($product); ?>
                    <figcaption><?= e($product['name']) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <div class="slide-controls" hidden>
            <button type="button" data-prev aria-label="Предыдущий слайд">‹</button>
            <span data-slide-count></span>
            <button type="button" data-next aria-label="Следующий слайд">›</button>
        </div>
    </div>
</section>
<section id="collection" class="collection">
    <h2>Ассортимент</h2>
    <div class="collection-grid">
        <?php foreach ($products as $product): ?>
            <article>
                <p class="eyebrow"><?= e($product['category']) ?></p>
                <h3><a href="product.php?id=<?= $product['id'] ?>"><?= e($product['name']) ?></a></h3>
                <p><?= e($product['summary']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
