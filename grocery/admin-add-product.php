<?php include 'header.php'; ?>

<div class="admin-layout">
    <?php include 'admin-sidebar.php'; ?>

    <div class="admin-content">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Add New Product</h2>
                <p class="text-muted mb-0">Fill in the details to add a new product</p>
            </div>
            <a href="admin-products.php" class="btn btn-outline-custom" style="width:auto;">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Products
            </a>
        </div>

        <form>
            <div class="row g-4">
                <!-- Left: Main Details -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-4 pb-3 border-bottom">Product Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="e.g. Fresh Red Apple" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option>Fruits</option>
                                    <option>Vegetables</option>
                                    <option>Dairy</option>
                                    <option>Grains</option>
                                    <option>Beverages</option>
                                    <option>Snacks</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SKU Code</label>
                                <input type="text" class="form-control" placeholder="e.g. FR-001">
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Product Description</label>
                            <textarea class="form-control" rows="4" placeholder="Write a short description..."></textarea>
                        </div>
                    </div>

                    <!-- Pricing & Stock -->
                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-4 pb-3 border-bottom">Pricing & Inventory</h5>
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" placeholder="0.00" step="0.01" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Discount Price (₹)</label>
                                <input type="number" class="form-control" placeholder="0.00" step="0.01">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Unit</label>
                                <select class="form-select">
                                    <option>1 kg</option>
                                    <option>500 g</option>
                                    <option>1 L</option>
                                    <option>1 pc</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" placeholder="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Low Stock Alert (units)</label>
                                <input type="number" class="form-control" placeholder="10">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Image & Status -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-4 pb-3 border-bottom">Product Image</h5>
                        
                        <div class="image-upload-box mb-3">
                            <i class="fa-solid fa-cloud-arrow-up fs-1 text-muted mb-2"></i>
                            <p class="mb-1 fw-semibold">Click to upload image</p>
                            <small class="text-muted">PNG, JPG up to 5MB</small>
                            <input type="file" class="image-upload-input" accept="image/*">
                        </div>
                        
                        <label class="form-label">Or paste image URL</label>
                        <input type="url" class="form-control" placeholder="https://example.com/image.jpg">
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-4 pb-3 border-bottom">Visibility</h5>
                        
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="activeSwitch" checked>
                            <label class="form-check-label fw-semibold" for="activeSwitch">Active (Visible in shop)</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="featuredSwitch">
                            <label class="form-check-label fw-semibold" for="featuredSwitch">Featured Product</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="newSwitch">
                            <label class="form-check-label fw-semibold" for="newSwitch">Mark as New Arrival</label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card border-0 shadow-sm p-4">
                        <button type="submit" class="btn btn-danger-custom py-3 mb-2">
                            <i class="fa-solid fa-plus me-2"></i> Add Product
                        </button>
                        <button type="button" class="btn btn-outline-custom py-3">
                            Save as Draft
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>