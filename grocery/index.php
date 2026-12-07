<?php include 'header.php'; ?>

<!-- =========================================
     HERO SECTION
     ========================================= -->
<section class="hero-section">
    <?php if (isset($_GET['logout'])): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-check-circle me-2"></i>You have been logged out successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>
    <div class="container position-relative z-1">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill mb-3 fs-6">
                    <i class="fa-solid fa-bolt text-warning me-1"></i> Delivery in 30 Minutes
                </span>
                <h1 class="hero-title">
                    Fresh Groceries,<br>
                    <span class="text-warning">Delivered</span> to Your Door.
                </h1>
                <p class="hero-text">
                    Shop from a wide range of fresh fruits, vegetables, dairy, and daily essentials. 
                    Get premium quality groceries delivered to your doorstep at the best prices.
                </p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="shop.php" class="btn btn-light text-danger fw-bold px-4 py-3 rounded-pill fs-5">
                        <i class="fa-solid fa-cart-plus me-2"></i> Start Shopping
                    </a>
                    <a href="#categories" class="btn btn-outline-light fw-bold px-4 py-3 rounded-pill fs-5">
                        Browse Categories
                    </a>
                </div>
                <!-- Trust Stats -->
                <div class="d-flex gap-4 text-white">
                    <div>
                        <h4 class="fw-bold mb-0">10K+</h4>
                        <small class="opacity-75">Happy Customers</small>
                    </div>
                    <div class="border-start border-light border-opacity-25 ps-4">
                        <h4 class="fw-bold mb-0">500+</h4>
                        <small class="opacity-75">Products</small>
                    </div>
                    <div class="border-start border-light border-opacity-25 ps-4">
                        <h4 class="fw-bold mb-0">4.9★</h4>
                        <small class="opacity-75">Rating</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-center">
                <!-- Hero Image -->
                <div class="hero-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Fresh Groceries" class="img-fluid rounded-4 shadow-lg">
                </div>
            </div>
        </div>
    </div>
    <!-- Decorative Circle -->
    <div class="hero-decoration"></div>
</section>

<!-- =========================================
     FEATURES STRIP
     ========================================= -->
<section class="features-strip">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fa-solid fa-truck-fast"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Fast Delivery</h6>
                        <small class="text-muted">Within 30 minutes</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fa-solid fa-leaf"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">100% Fresh</h6>
                        <small class="text-muted">Farm to doorstep</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Secure Payment</h6>
                        <small class="text-muted">100% protected</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fa-solid fa-headset"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">24/7 Support</h6>
                        <small class="text-muted">Always here to help</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================
     CATEGORIES SECTION
     ========================================= -->
<section class="py-5" id="categories">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">Shop by Category</span>
            <h2 class="section-title">Explore Our Categories</h2>
            <p class="text-muted">Find everything you need, organized by category</p>
        </div>
        <div class="row g-4">
            <!-- Fruits -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="shop.php" class="category-card text-decoration-none">
                    <div class="category-img" style="background: linear-gradient(135deg, #FEE2E2, #FECACA);">
                        <i class="fa-solid fa-apple-whole" style="color: #DC2626;"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark mt-3">Fruits</h6>
                    <small class="text-muted">120+ items</small>
                </a>
            </div>
            <!-- Vegetables -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="shop.php" class="category-card text-decoration-none">
                    <div class="category-img" style="background: linear-gradient(135deg, #D1FAE5, #A7F3D0);">
                        <i class="fa-solid fa-carrot" style="color: #10B981;"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark mt-3">Vegetables</h6>
                    <small class="text-muted">95+ items</small>
                </a>
            </div>
            <!-- Dairy -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="shop.php" class="category-card text-decoration-none">
                    <div class="category-img" style="background: linear-gradient(135deg, #FEF3C7, #FDE68A);">
                        <i class="fa-solid fa-cow" style="color: #F59E0B;"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark mt-3">Dairy</h6>
                    <small class="text-muted">60+ items</small>
                </a>
            </div>
            <!-- Grains -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="shop.php" class="category-card text-decoration-none">
                    <div class="category-img" style="background: linear-gradient(135deg, #DBEAFE, #BFDBFE);">
                        <i class="fa-solid fa-wheat-awn" style="color: #3B82F6;"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark mt-3">Grains</h6>
                    <small class="text-muted">80+ items</small>
                </a>
            </div>
            <!-- Beverages -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="shop.php" class="category-card text-decoration-none">
                    <div class="category-img" style="background: linear-gradient(135deg, #EDE9FE, #DDD6FE);">
                        <i class="fa-solid fa-mug-hot" style="color: #8B5CF6;"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark mt-3">Beverages</h6>
                    <small class="text-muted">45+ items</small>
                </a>
            </div>
            <!-- Snacks -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="shop.php" class="category-card text-decoration-none">
                    <div class="category-img" style="background: linear-gradient(135deg, #FCE7F3, #FBCFE8);">
                        <i class="fa-solid fa-cookie-bite" style="color: #EC4899;"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark mt-3">Snacks</h6>
                    <small class="text-muted">70+ items</small>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =========================================
     FEATURED PRODUCTS
     ========================================= -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
            <div>
                <span class="section-subtitle">Best Sellers</span>
                <h2 class="section-title mb-0">Featured Products</h2>
            </div>
            <a href="shop.php" class="btn btn-outline-custom" style="width:auto;">
                View All <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            <!-- Product 1 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card">
                    <div class="product-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=600&q=80" alt="Apple">
                        <span class="product-badge">-15%</span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <span class="product-category mb-1">Fruits</span>
                        <h6 class="fw-bold mb-2">Fresh Red Apple (1kg)</h6>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="product-price">₹ 120</span>
                            <small class="text-muted text-decoration-line-through">₹ 140</small>
                        </div>
                        <button class="btn btn-danger-custom mt-auto">
                            <i class="fa-solid fa-cart-plus me-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <!-- Product 2 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card">
                    <div class="product-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?w=600&q=80" alt="Milk">
                        <span class="product-badge">Fresh</span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <span class="product-category mb-1">Dairy</span>
                        <h6 class="fw-bold mb-2">Fresh Whole Milk (1L)</h6>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="product-price">₹ 65</span>
                        </div>
                        <button class="btn btn-danger-custom mt-auto">
                            <i class="fa-solid fa-cart-plus me-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <!-- Product 3 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card">
                    <div class="product-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?w=600&q=80" alt="Rice">
                        <span class="product-badge">-10%</span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <span class="product-category mb-1">Grains</span>
                        <h6 class="fw-bold mb-2">Basmati Rice (5kg)</h6>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="product-price">₹ 450</span>
                            <small class="text-muted text-decoration-line-through">₹ 500</small>
                        </div>
                        <button class="btn btn-danger-custom mt-auto">
                            <i class="fa-solid fa-cart-plus me-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <!-- Product 4 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card">
                    <div class="product-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=600&q=80" alt="Tomato">
                        <span class="product-badge">Organic</span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <span class="product-category mb-1">Vegetables</span>
                        <h6 class="fw-bold mb-2">Organic Tomatoes (500g)</h6>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="product-price">₹ 45</span>
                        </div>
                        <button class="btn btn-danger-custom mt-auto">
                            <i class="fa-solid fa-cart-plus me-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================
     PROMO BANNER
     ========================================= -->
<section class="py-5">
    <div class="container">
        <div class="promo-banner rounded-4 p-5 position-relative overflow-hidden">
            <div class="row align-items-center">
                <div class="col-lg-7 position-relative z-1">
                    <span class="badge bg-white text-danger px-3 py-2 rounded-pill mb-3 fw-bold">LIMITED OFFER</span>
                    <h2 class="text-white fw-bold mb-3 display-5">Get 20% Off on<br>Your First Order</h2>
                    <p class="text-white opacity-75 mb-4 fs-5">Use code <span class="fw-bold text-warning">FRESH20</span> at checkout. Valid for new customers only.</p>
                    <a href="register.php" class="btn btn-light text-danger fw-bold px-4 py-3 rounded-pill fs-5">
                        Register Now <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-center">
                    <i class="fa-solid fa-gift text-white opacity-25" style="font-size: 12rem;"></i>
                </div>
            </div>
            <div class="promo-decoration"></div>
        </div>
    </div>
</section>

<!-- =========================================
     WHY CHOOSE US
     ========================================= -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">Why FreshCart?</span>
            <h2 class="section-title">Why Thousands Choose Us</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fa-solid fa-bolt"></i></div>
                    <h5 class="fw-bold mb-2">Lightning Fast Delivery</h5>
                    <p class="text-muted mb-0">Get your groceries delivered in under 30 minutes with our optimized delivery network.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fa-solid fa-seedling"></i></div>
                    <h5 class="fw-bold mb-2">Farm-Fresh Quality</h5>
                    <p class="text-muted mb-0">We source directly from local farms to ensure every product is fresh and chemical-free.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                    <h5 class="fw-bold mb-2">Best Price Guarantee</h5>
                    <p class="text-muted mb-0">Enjoy the most competitive prices with daily deals, discounts, and cashback offers.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fa-solid fa-rotate-left"></i></div>
                    <h5 class="fw-bold mb-2">Easy Returns</h5>
                    <p class="text-muted mb-0">Not satisfied? Get a hassle-free refund or replacement within 24 hours.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fa-solid fa-mobile-screen"></i></div>
                    <h5 class="fw-bold mb-2">Easy Ordering</h5>
                    <p class="text-muted mb-0">Shop anytime, anywhere from our website with a smooth and intuitive interface.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fa-solid fa-headset"></i></div>
                    <h5 class="fw-bold mb-2">24/7 Customer Support</h5>
                    <p class="text-muted mb-0">Our support team is always available to help you with any queries or issues.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================
     TESTIMONIALS
     ========================================= -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">Testimonials</span>
            <h2 class="section-title">What Our Customers Say</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="text-warning mb-3">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="mb-4 text-muted">"FreshCart has completely changed how I shop for groceries. The delivery is always on time and the products are incredibly fresh!"</p>
                    <div class="d-flex align-items-center gap-3">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="rounded-circle" width="50" height="50" alt="Customer">
                        <div>
                            <h6 class="fw-bold mb-0">Priya Sharma</h6>
                            <small class="text-muted">Regular Customer</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="text-warning mb-3">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="mb-4 text-muted">"The prices are unbeatable and the quality is outstanding. I love the 30-minute delivery feature — it's a lifesaver!"</p>
                    <div class="d-flex align-items-center gap-3">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="rounded-circle" width="50" height="50" alt="Customer">
                        <div>
                            <h6 class="fw-bold mb-0">Rahul Verma</h6>
                            <small class="text-muted">Verified Buyer</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="text-warning mb-3">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                    <p class="mb-4 text-muted">"Excellent customer service and a wide variety of products. FreshCart is now my go-to grocery store. Highly recommended!"</p>
                    <div class="d-flex align-items-center gap-3">
                        <img src="https://randomuser.me/api/portraits/women/65.jpg" class="rounded-circle" width="50" height="50" alt="Customer">
                        <div>
                            <h6 class="fw-bold mb-0">Anjali Patel</h6>
                            <small class="text-muted">Loyal Customer</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================
     CTA SECTION
     ========================================= -->
<section class="py-5">
    <div class="container">
        <div class="cta-section rounded-4 p-5 text-center">
            <h2 class="text-white fw-bold mb-3 display-6">Ready to Start Shopping?</h2>
            <p class="text-white opacity-75 mb-4 fs-5">Join thousands of happy customers and get your groceries delivered today.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="shop.php" class="btn btn-light text-danger fw-bold px-4 py-3 rounded-pill fs-5">
                    <i class="fa-solid fa-cart-plus me-2"></i> Shop Now
                </a>
                <a href="register.php" class="btn btn-outline-light fw-bold px-4 py-3 rounded-pill fs-5">
                    Create Account
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>