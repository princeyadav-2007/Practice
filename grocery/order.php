<?php include 'header.php'; ?>

<div class="container py-5 mt-4">
    <h2 class="fw-bold mb-4">Checkout & Place Order</h2>
    
    <div class="row g-4">
        <!-- Checkout Form -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-4 pb-3 border-bottom">Delivery Details</h5>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" placeholder="John Doe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="tel" class="form-control" placeholder="+91 98765 43210">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Delivery Address</label>
                        <textarea class="form-control" rows="3" placeholder="House No, Street, Area, City, Pincode"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Preferred Delivery Slot</label>
                        <select class="form-select">
                            <option>Morning (8:00 AM - 12:00 PM)</option>
                            <option>Evening (4:00 PM - 8:00 PM)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-danger-custom py-3 fs-5">
                        <i class="fa-solid fa-check-circle me-2"></i> Place Order Now
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-4 pb-3 border-bottom">Your Order</h5>
                <!-- Mini Cart -->
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" class="rounded" width="50" height="50" style="object-fit:cover;">
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-semibold">Fresh Red Apple</h6>
                        <small class="text-muted">Qty: 1</small>
                    </div>
                    <span class="fw-bold">₹ 120</span>
                </div>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" class="rounded" width="50" height="50" style="object-fit:cover;">
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-semibold">Fresh Whole Milk</h6>
                        <small class="text-muted">Qty: 2</small>
                    </div>
                    <span class="fw-bold">₹ 130</span>
                </div>
                
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold">₹ 250</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Delivery</span>
                    <span class="fw-bold text-success">Free</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <span class="fw-bold fs-5">Total Payable</span>
                    <span class="total-price">₹ 250</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>