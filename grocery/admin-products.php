<?php include 'header.php'; ?>

<div class="admin-layout">
    <?php include 'admin-sidebar.php'; ?>

    <!-- Admin Content -->
    <div class="admin-content">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">Product Management</h2>
                <p class="text-muted mb-0">Manage all your grocery products in one place</p>
            </div>
            <a href="admin-add-product.php" class="btn btn-danger-custom px-4" style="width:auto;">
                <i class="fa-solid fa-plus me-2"></i> Add New Product
            </a>
        </div>

        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="stat-card total">
                    <div class="stat-icon total"><i class="fa-solid fa-box"></i></div>
                    <div>
                        <h6 class="text-muted mb-1 fw-semibold small">Total Products</h6>
                        <h4 class="fw-bold mb-0">48</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card delivered">
                    <div class="stat-icon delivered"><i class="fa-solid fa-check"></i></div>
                    <div>
                        <h6 class="text-muted mb-1 fw-semibold small">In Stock</h6>
                        <h4 class="fw-bold mb-0">42</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card pending">
                    <div class="stat-icon pending"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div>
                        <h6 class="text-muted mb-1 fw-semibold small">Low Stock</h6>
                        <h4 class="fw-bold mb-0">4</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card" style="border-left-color:#6B7280;">
                    <div class="stat-icon" style="background:#F3F4F6;color:#6B7280;"><i class="fa-solid fa-xmark"></i></div>
                    <div>
                        <h6 class="text-muted mb-1 fw-semibold small">Out of Stock</h6>
                        <h4 class="fw-bold mb-0">2</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card border-0 shadow-sm p-3 mb-4">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" placeholder="Search products...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option>All Categories</option>
                        <option>Fruits</option>
                        <option>Vegetables</option>
                        <option>Dairy</option>
                        <option>Grains</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option>All Status</option>
                        <option>In Stock</option>
                        <option>Low Stock</option>
                        <option>Out of Stock</option>
                    </select>
                </div>
                <div class="col-md-2 text-md-end">
                    <button class="btn btn-outline-custom w-100"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card border-0 shadow-sm p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><input type="checkbox" class="form-check-input"></th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Product 1 -->
                        <tr>
                            <td><input type="checkbox" class="form-check-input"></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=80&q=80" class="rounded" width="50" height="50" style="object-fit:cover;">
                                    <div>
                                        <h6 class="fw-bold mb-0">Fresh Red Apple</h6>
                                        <small class="text-muted">SKU: FR-001</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-danger bg-opacity-10 text-danger">Fruits</span></td>
                            <td class="fw-bold">₹ 120</td>
                            <td>85 units</td>
                            <td><span class="status-badge status-delivered">In Stock</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="admin-edit-product.php" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <!-- Product 2 -->
                        <tr>
                            <td><input type="checkbox" class="form-check-input"></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=80&q=80" class="rounded" width="50" height="50" style="object-fit:cover;">
                                    <div>
                                        <h6 class="fw-bold mb-0">Organic Tomatoes</h6>
                                        <small class="text-muted">SKU: VG-002</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-success bg-opacity-10 text-success">Vegetables</span></td>
                            <td class="fw-bold">₹ 45</td>
                            <td>12 units</td>
                            <td><span class="status-badge status-pending">Low Stock</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="admin-edit-product.php" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <!-- Product 3 -->
                        <tr>
                            <td><input type="checkbox" class="form-check-input"></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?w=80&q=80" class="rounded" width="50" height="50" style="object-fit:cover;">
                                    <div>
                                        <h6 class="fw-bold mb-0">Fresh Whole Milk</h6>
                                        <small class="text-muted">SKU: DR-003</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-warning bg-opacity-10 text-warning">Dairy</span></td>
                            <td class="fw-bold">₹ 65</td>
                            <td>0 units</td>
                            <td><span class="badge bg-secondary">Out of Stock</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="admin-edit-product.php" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <!-- Product 4 -->
                        <tr>
                            <td><input type="checkbox" class="form-check-input"></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?w=80&q=80" class="rounded" width="50" height="50" style="object-fit:cover;">
                                    <div>
                                        <h6 class="fw-bold mb-0">Basmati Rice 5kg</h6>
                                        <small class="text-muted">SKU: GR-004</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary">Grains</span></td>
                            <td class="fw-bold">₹ 450</td>
                            <td>60 units</td>
                            <td><span class="status-badge status-delivered">In Stock</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="admin-edit-product.php" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <nav class="mt-4">
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#" style="background:var(--primary-red);border-color:var(--primary-red);">1</a></li>
                    <li class="page-item"><a class="page-link" href="#" style="color:var(--primary-red);">2</a></li>
                    <li class="page-item"><a class="page-link" href="#" style="color:var(--primary-red);">3</a></li>
                    <li class="page-item"><a class="page-link" href="#" style="color:var(--primary-red);">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>