<?php include 'header.php'; ?>

<div class="container py-5 mt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-1">Shop Groceries</h2>
            <p class="text-muted mb-0">Browse our fresh selection</p>
        </div>
        <select class="form-select w-auto d-none d-md-block">
            <option>All Categories</option>
            <option>Fruits</option>
            <option>Vegetables</option>
            <option>Dairy</option>
        </select>
    </div>

    <!-- Product Grid -->
    <div class="row g-4">
        <!-- Product 1 -->
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card">
                <div class="product-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Apple">
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <span class="product-category mb-1">Fruits</span>
                    <h6 class="fw-bold mb-2">Fresh Red Apple (1kg)</h6>
                    <div class="mt-auto d-flex justify-content-between align-items-center mb-3">
                        <span class="product-price">₹ 120</span>
                    </div>
                    <button class="btn btn-danger-custom">
                        <i class="fa-solid fa-cart-plus me-2"></i>Add to Cart
                    </button>
                </div>
            </div>
        </div>
        <!-- Product 2 -->
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card">
                <div class="product-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1592924357228-91a4daadcfea?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Tomato">
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <span class="product-category mb-1">Vegetables</span>
                    <h6 class="fw-bold mb-2">Organic Tomatoes (500g)</h6>
                    <div class="mt-auto d-flex justify-content-between align-items-center mb-3">
                        <span class="product-price">₹ 45</span>
                    </div>
                    <button class="btn btn-danger-custom">
                        <i class="fa-solid fa-cart-plus me-2"></i>Add to Cart
                    </button>
                </div>
            </div>
        </div>
        <!-- Product 3 -->
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card">
                <div class="product-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Milk">
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <span class="product-category mb-1">Dairy</span>
                    <h6 class="fw-bold mb-2">Fresh Whole Milk (1L)</h6>
                    <div class="mt-auto d-flex justify-content-between align-items-center mb-3">
                        <span class="product-price">₹ 65</span>
                    </div>
                    <button class="btn btn-danger-custom">
                        <i class="fa-solid fa-cart-plus me-2"></i>Add to Cart
                    </button>
                </div>
            </div>
        </div>
        <!-- Product 4 -->
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card">
                <div class="product-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Rice">
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <span class="product-category mb-1">Grains</span>
                    <h6 class="fw-bold mb-2">Basmati Rice (5kg)</h6>
                    <div class="mt-auto d-flex justify-content-between align-items-center mb-3">
                        <span class="product-price">₹ 450</span>
                    </div>
                    <button class="btn btn-danger-custom">
                        <i class="fa-solid fa-cart-plus me-2"></i>Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>