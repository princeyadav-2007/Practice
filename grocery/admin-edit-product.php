<?php include 'header.php'; ?>

<div class="admin-layout">
    <?php include 'admin-sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Edit Product</h2>
                <p class="text-muted mb-0">Update product details for <strong>Fresh Red Apple</strong></p>
            </div>
            <a href="admin-products.php" class="btn btn-outline-custom" style="width:auto;">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Products
            </a>
        </div>

        <form>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-4 pb-3 border-bottom">Product Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" value="Fresh Red Apple" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" required>
                                    <option selected>Fruits</option>
                                    <option>Vegetables</option>
                                    <option>Dairy</option>
                                    <option>Grains</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SKU Code</label>
                                <input type="text" class="form-control" value="FR-001">
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Product Description</label>
                            <textarea class="form-control" rows="4">Crisp and sweet red apples sourced from organic farms. Perfect for snacking and salads.</textarea>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-4 pb-3 border-bottom">Pricing & Inventory</h5>
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" value="120" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Discount Price (₹)</label>
                                <input type="number" class="form-control" value="110">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Unit</label>
                                <select class="form-select">
                                    <option selected>1 kg</option>
                                    <option>500 g</option>
                                    <option>1 L</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" value="85" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Low Stock Alert</label>
                                <input type="number" class="form-control" value="10">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-4 pb-3 border-bottom">Product Image</h5>
                        <div class="text-center mb-3">
                            <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=300&q=80" class="img-fluid rounded" style="max-height:180px;object-fit:cover;">
                        </div>
                        <div class="image-upload-box mb-3">
                            <i class="fa-solid fa-cloud-arrow-up fs-1 text-muted mb-2"></i>
                            <p class="mb-1 fw-semibold">Replace image</p>
                            <input type="file" class="image-upload-input" accept="image/*">
                        </div>
                        <label class="form-label">Or image URL</label>
                        <input type="url" class="form-control" value="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6">
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <h5 class="fw-bold mb-4 pb-3 border-bottom">Visibility</h5>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="activeSwitch" checked>
                            <label class="form-check-label fw-semibold" for="activeSwitch">Active</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="featuredSwitch" checked>
                            <label class="form-check-label fw-semibold" for="featuredSwitch">Featured</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="newSwitch">
                            <label class="form-check-label fw-semibold" for="newSwitch">New Arrival</label>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm p-4">
                        <button type="submit" class="btn btn-danger-custom py-3 mb-2">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Save Changes
                        </button>
                        <a href="admin-products.php" class="btn btn-outline-custom py-3">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>