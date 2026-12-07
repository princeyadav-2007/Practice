<?php
$pageTitle = "PixelGearX | Gaming Gear for Every Player";
require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/navbar.php";
?>
<main>
  <section class="hero container">
    <div class="hero-copy">
      <span class="eyebrow">LEVEL UP YOUR GAME</span>
      <h1>Gear Up.<br><span>Play Beyond.</span></h1>
      <p>Discover gaming accessories built for precision, comfort and performance.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="shop.php">Shop now <span aria-hidden="true">→</span></a>
        <a class="btn btn-ghost" href="#categories">Explore categories</a>
      </div>
      <div class="hero-note"><span class="status-dot"></span> Built for the next level of play</div>
    </div>
    <div class="hero-art" role="img" aria-label="Gaming setup illustration">
      <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
      <div class="hero-product"><span>PGX</span><strong>PRO<br>GAMING</strong><small>PRECISION SERIES</small></div>
      <div class="float-chip chip-one">⚡ Low latency</div>
      <div class="float-chip chip-two">✦ Pro control</div>
    </div>
  </section>

  <section class="section container" id="categories">
    <div class="section-heading">
      <div><span class="eyebrow">FIND YOUR EDGE</span><h2>Shop by category</h2></div>
      <a class="text-link" href="shop.php">View all products →</a>
    </div>
    <div class="category-grid">
      <a class="category-card" href="shop.php?category=mouse"><span class="category-icon">🖱️</span><h3>Gaming Mice</h3><p>Fast. Accurate. Ready.</p></a>
      <a class="category-card" href="shop.php?category=keyboard"><span class="category-icon">⌨️</span><h3>Keyboards</h3><p>Every keystroke counts.</p></a>
      <a class="category-card" href="shop.php?category=headset"><span class="category-icon">🎧</span><h3>Headsets</h3><p>Hear every detail.</p></a>
      <a class="category-card" href="shop.php?category=accessories"><span class="category-icon">🎮</span><h3>Accessories</h3><p>Complete your setup.</p></a>
    </div>
  </section>

  <section class="section container">
    <div class="section-heading">
      <div><span class="eyebrow">PLAYER FAVOURITES</span><h2>Featured gear</h2></div>
      <a class="text-link" href="shop.php">Browse shop →</a>
    </div>
    <div class="product-grid">
      <article class="product-card"><div class="product-visual visual-blue"><span class="product-tag">BESTSELLER</span><span class="product-emoji">🖱️</span></div><div class="product-info"><p class="muted">Gaming mouse</p><h3>PGX Strike Pro Mouse</h3><div class="product-bottom"><strong>₹1,499</strong><a href="product.php?id=1" aria-label="View PGX Strike Pro Mouse">View product ↗</a></div></div></article>
      <article class="product-card"><div class="product-visual visual-purple"><span class="product-emoji">⌨️</span></div><div class="product-info"><p class="muted">Mechanical keyboard</p><h3>PGX Phantom Keyboard</h3><div class="product-bottom"><strong>₹2,999</strong><a href="product.php?id=2" aria-label="View PGX Phantom Keyboard">View product ↗</a></div></div></article>
      <article class="product-card"><div class="product-visual visual-pink"><span class="product-emoji">🎧</span></div><div class="product-info"><p class="muted">Gaming headset</p><h3>PGX Pulse Headset</h3><div class="product-bottom"><strong>₹1,999</strong><a href="product.php?id=3" aria-label="View PGX Pulse Headset">View product ↗</a></div></div></article>
    </div>
  </section>

  <section class="promo container">
    <div><span class="eyebrow">THE PIXELGEARX PROMISE</span><h2>Your setup.<br><span>Your advantage.</span></h2><p>Thoughtful gear for focused players. Find the tools that fit your play style.</p><a class="btn btn-primary" href="shop.php">Explore the store →</a></div>
    <div class="promo-mark">PGX<span>✦</span></div>
  </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
