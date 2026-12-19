<?php
$pageTitle = 'Welcome';
require_once 'includes/header.php';
$popularItems = db()->query(
    "SELECT * FROM menu_items
     WHERE is_available = 1
     ORDER BY id DESC
     LIMIT 6"
)->fetchAll();
?>

<!-- HERO SECTION -->
<section class="hero container-fluid">
    <div class="row align-items-center min-vh-75">
        <div class="col-12 col-md-10 col-lg-7 hero-copy reveal-left">

            <div class="eyebrow">A little comfort in every cup</div>

            <h1 class="hero-title">
                <span>Where every moment</span>
                <strong>Tastes <em>Better.</em></strong>
            </h1>

            <p>
                Slow down, settle in, and enjoy freshly prepared favourites
                in a warm and welcoming space.
            </p>

            <div class="hero-actions d-flex flex-wrap gap-3 align-items-center">
                <a class="btn" href="menu.php">Explore our menu</a>
                <a class="btn-outline" href="reserve.php">Book a table</a>
            </div>

        </div>
    </div>
</section>

<!-- ABOUT US SECTION -->
<section class="about-section section">

    <div class="about-image reveal-left">
        <img
            src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1000"
            alt="Warm and welcoming cafe interior"
        >
        <div class="about-image-label">
            <span>✦</span>
            <div>
                <strong>Made with love</strong>
                <small>Served with care</small>
            </div>
        </div>
    </div>

    <div class="about-copy reveal-right">
        <div class="eyebrow">Our story</div>

        <h2>A little place with a lot of heart.</h2>

        <p>
            We believe a cafe is more than just a place to eat.
            It is where conversations begin, friendships grow,
            and everyday moments become special.
        </p>

        <p>
            From freshly brewed coffee to delicious food,
            every detail is thoughtfully prepared to make
            your visit comfortable and memorable.
        </p>

        <div class="about-highlights">
            <div>
                <span>✦</span>
                <strong>Fresh Ingredients</strong>
            </div>

            <div>
                <span>☕</span>
                <strong>Quality Coffee</strong>
            </div>

            <div>
                <span>♡</span>
                <strong>Warm Hospitality</strong>
            </div>
        </div>

        <a href="menu.php" class="btn">Discover Our Menu</a>
    </div>

</section>

<!-- POPULAR DISHES SECTION -->
<section class="section">

    <div class="section-head reveal">
        <div class="eyebrow">Our favourites</div>
        <h2>Something delicious awaits.</h2>
        <p class="muted">Discover some of our freshly prepared favourites.</p>
    </div>

    <?php if ($popularItems): ?>

        <div class="menu-grid">

            <?php foreach ($popularItems as $item): ?>

                <article class="menu-card reveal">

                    <img
                        src="<?= e($item['image_url'] ?: 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800') ?>"
                        alt="<?= e($item['name']) ?>"
                    >

                    <div class="menu-info">

                        <div class="eyebrow">
                            <?= e($item['category']) ?>
                        </div>

                        <h3><?= e($item['name']) ?></h3>

                        <p class="muted">
                            <?= e($item['description']) ?>
                        </p>

                        <div class="price">
                            <?= money($item['price']) ?>
                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty">Our delicious menu is coming soon.</div>

    <?php endif; ?>

    <div style="text-align:center;margin-top:35px" class="reveal">
        <a href="menu.php" class="btn">Explore Full Menu</a>
    </div>

</section>

<!-- SPECIAL OFFERS SECTION -->
<section class="section offers-section">

    <div class="section-head reveal">
        <div class="eyebrow">Something special for you</div>
        <h2>Little treats, lovely deals.</h2>
        <p class="muted">Make your cafe moments even more special with our exclusive offers.</p>
    </div>

    <div class="offers-grid">

        <article class="offer-card reveal">
            <div class="offer-badge">20% OFF</div>
            <div class="offer-content">
                <div class="eyebrow">Coffee Special</div>
                <h3>Your favourite coffee, for less.</h3>
                <p>Enjoy a little extra happiness with selected coffee favourites.</p>
                <a href="menu.php">Explore Menu →</a>
            </div>
            <div class="offer-icon">☕</div>
        </article>

        <article class="offer-card offer-featured reveal">
            <div class="offer-badge">COMBO DEAL</div>
            <div class="offer-content">
                <div class="eyebrow">Perfect Pair</div>
                <h3>Good food. Better together.</h3>
                <p>Enjoy a delicious food and beverage combination.</p>
                <a href="menu.php">Explore Menu →</a>
            </div>
            <div class="offer-icon">✦</div>
        </article>

        <article class="offer-card reveal">
            <div class="offer-badge">SPECIAL TREAT</div>
            <div class="offer-content">
                <div class="eyebrow">Sweet Moments</div>
                <h3>A little sweetness goes a long way.</h3>
                <p>Discover delightful treats for your sweetest moments.</p>
                <a href="menu.php">Explore Menu →</a>
            </div>
            <div class="offer-icon">♡</div>
        </article>

    </div>

</section>

<!-- FOOD GALLERY SECTION -->
<section class="section gallery-section">

    <div class="section-head reveal">
        <div class="eyebrow">A feast for your eyes</div>
        <h2>Moments worth savouring.</h2>
        <p class="muted">A little glimpse of the flavours, spaces and moments we love.</p>
    </div>

    <div class="gallery-grid">

        <div class="gallery-item gallery-large reveal">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1000"
                 alt="Freshly brewed coffee">
            <div class="gallery-overlay">
                <span>Coffee Moments</span>
            </div>
        </div>

        <div class="gallery-item reveal">
            <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800"
                 alt="Freshly baked bread">
            <div class="gallery-overlay">
                <span>Freshly Baked</span>
            </div>
        </div>

        <div class="gallery-item reveal">
            <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800"
                 alt="Hot coffee">
            <div class="gallery-overlay">
                <span>Everyday Favourites</span>
            </div>
        </div>

        <div class="gallery-item reveal">
            <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=800"
                 alt="Delicious pastries">
            <div class="gallery-overlay">
                <span>Sweet Treats</span>
            </div>
        </div>

        <div class="gallery-item reveal">
            <img src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=800"
                 alt="Cosy cafe interior">
            <div class="gallery-overlay">
                <span>Our Cosy Space</span>
            </div>
        </div>

    </div>

</section>

<!-- CUSTOMER REVIEWS SECTION -->
<section class="section reviews-section">

    <div class="section-head reveal">
        <div class="eyebrow">Kind words from our guests</div>
        <h2>Made special by you.</h2>
        <p class="muted">Every visit means something to us. Here's what our guests say.</p>
    </div>

    <div class="reviews-grid">

        <article class="review-card reveal">
            <div class="review-stars">★★★★★</div>
            <p class="review-text">
                "A beautiful place to relax with friends. The coffee was
                amazing and the atmosphere was so welcoming."
            </p>
            <div class="review-author">
                <div class="review-avatar">A</div>
                <div>
                    <h4>Arun Kumar</h4>
                    <span>Regular Guest</span>
                </div>
            </div>
        </article>

        <article class="review-card reveal">
            <div class="review-stars">★★★★★</div>
            <p class="review-text">
                "Loved the food and the ambience. Everything was
                presented beautifully. Definitely coming back!"
            </p>
            <div class="review-author">
                <div class="review-avatar">P</div>
                <div>
                    <h4>Keshava</h4>
                    <span>Happy Customer</span>
                </div>
            </div>
        </article>

        <article class="review-card reveal">
            <div class="review-stars">★★★★★</div>
            <p class="review-text">
                "One of my favourite places for a peaceful coffee break.
                Great service and delicious food."
            </p>
            <div class="review-author">
                <div class="review-avatar">R</div>
                <div>
                    <h4>Madhava</h4>
                    <span>Food Lover</span>
                </div>
            </div>
        </article>

    </div>

</section>

<!-- RESERVATION SECTION -->
<section class="reservation-banner reveal">

    <div class="reservation-content">
        <div class="eyebrow">An experience worth sharing</div>

        <h2>Your perfect table<br>is waiting for you.</h2>

        <p>
            Gather your favourite people, enjoy delicious food
            and make beautiful memories with us.
        </p>

        <a href="reserve.php" class="btn">
            Reserve Your Table →
        </a>
    </div>

    <div class="reservation-decoration">✦</div>

</section>

<!-- CAFE EXPERIENCE SECTION -->
<section class="section">

    <div class="section-head reveal">
        <div class="eyebrow">The cafe experience</div>
        <h2>Made for your everyday moments</h2>
        <p class="muted">A relaxed place for good conversations, comforting food and your favourite coffee.</p>
    </div>

    <div class="features">

        <article class="feature reveal">
            <div class="symbol">☕</div>
            <h3>Freshly brewed</h3>
            <p class="muted">Coffee and beverages prepared fresh for every order.</p>
        </article>

        <article class="feature reveal">
            <div class="symbol">✦</div>
            <h3>Made with care</h3>
            <p class="muted">Simple, satisfying favourites made with quality ingredients.</p>
        </article>

        <article class="feature reveal">
            <div class="symbol">♧</div>
            <h3>Your cosy corner</h3>
            <p class="muted">A comfortable spot for friends, family and quiet breaks.</p>
        </article>

    </div>

</section>

<!-- RESERVATION CTA -->
<section class="section reveal" style="background:#191814;text-align:center">

    <div class="eyebrow">Your table is waiting</div>

    <h2>Make room for a good time.</h2>

    <p class="muted">Plan your next visit with a quick reservation.</p>

    <a class="btn" href="reserve.php">Reserve a table</a>

</section>

<?php require_once 'includes/footer.php'; ?>