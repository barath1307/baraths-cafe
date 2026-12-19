<?php
$pageTitle='Our Menu';
require_once 'includes/header.php';
$items=db()->query("SELECT * FROM menu_items WHERE is_available=1 ORDER BY category, name")->fetchAll();
?>

<section class="page-heading">
    <div class="eyebrow">Fresh from our kitchen</div>
    <h1>Our Menu</h1>
    <p>Comforting favourites, made fresh and served with a smile.</p>
</section>

<section class="content">
<?php if(!$items): ?>

    <div class="empty">
        Our menu is being updated. Please check back soon.
    </div>

<?php else: ?>

    <div class="menu-grid">
        <?php foreach($items as $item): ?>

            <article class="menu-card reveal">
                <img
                    src="<?= e($item['image_url'] ?: 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800') ?>"
                    alt="<?= e($item['name']) ?>"
                >

                <div class="menu-info">
                    <div class="eyebrow"><?= e($item['category']) ?></div>
                    <h3><?= e($item['name']) ?></h3>
                    <p class="muted"><?= e($item['description']) ?></p>
                    <div class="price"><?= money($item['price']) ?></div>
                    <form action="add-to-cart.php" method="POST">
    <input type="hidden" name="menu_item_id" value="<?= (int) $item['id'] ?>">
    <button type="submit" class="btn">Add to Cart</button>
</form>
                </div>
            </article>

        <?php endforeach; ?>
    </div>

<?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>