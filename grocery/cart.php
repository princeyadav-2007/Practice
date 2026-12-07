<?php include 'header.php'; ?>

<div class="container py-5 mt-4">
    <h2 class="fw-bold mb-4">Shopping Cart</h2>
    
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle cart-table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Item 1 -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Apple">
                                        <div>
                                            <h6 class="fw-bold mb-0">Fresh Red Apple</h6>
                                            <small class="text-muted">1kg</small>
                                        </div>
                                    </div>
                                </td>
                                <td>₹ 120</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="qty-btn">-</button>
                                        <span class="fw-bold">1</span>
                                        <button class="qty-btn">+</button>
                                    </div>
                                </td>
                                <td class="fw-bold">₹ 120</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger border-0"><i class="fa-solid fa-trash-can"></i></button>
                                </td>
                            </tr>
                            <!-- Item 2 -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Milk">
                                        <div>
                                            <h6 class="fw-bold mb-0">Fresh Whole Milk</h6>
                                            <small class="text-muted">1L</small>
                                        </div>
                                    </div>
                                </td>
                                <td>₹ 65</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="qty-btn">-</button>
                                        <span class="fw-bold">2</span>
                                        <button class="qty-btn">+</button>
                                    </div>
                                </td>
                                <td class="fw-bold">₹ 130</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger border-0"><i class="fa-solid fa-trash-can"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="shop.php" class="btn btn-outline-custom mt-3 d-inline-block">
                <i class="fa-solid fa-arrow-left me-2"></i>Continue Shopping
            </a>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 summary-card">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold">₹ 250</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Delivery Fee</span>
                    <span class="fw-bold text-success">Free</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold fs-5">Grand Total</span>
                    <span class="total-price">₹ 250</span>
                </div>
                <a href="order.php" class="btn btn-danger-custom py-3 fs-5">
                    Proceed to Checkout <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
                <p class="text-center text-muted mt-3 mb-0" style="font-size: 0.85rem;">
                    <i class="fa-solid fa-shield-halved me-1"></i> Secure Checkout
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>