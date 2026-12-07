<?php include 'header.php'; ?>

<div class="admin-layout">
    <?php include 'admin-sidebar.php'; ?>

    <!-- Admin Content -->
    <div class="admin-content">
        
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">Dashboard Overview</h2>
                <p class="text-muted mb-0">Welcome back, Admin! Here's what's happening today.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="admin-add-product.php" class="btn btn-outline-custom" style="width:auto;">
                    <i class="fa-solid fa-plus me-2"></i> Add Product
                </a>
                <a href="admin-products.php" class="btn btn-danger-custom" style="width:auto;">
                    <i class="fa-solid fa-box me-2"></i> Manage Products
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-6">
                <div class="stat-card total">
                    <div class="stat-icon total"><i class="fa-solid fa-box"></i></div>
                    <div>
                        <h6 class="text-muted mb-1 fw-semibold small">Total Orders</h6>
                        <h3 class="fw-bold mb-0">124</h3>
                        <small class="text-success"><i class="fa-solid fa-arrow-up"></i> 12% this week</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card pending">
                    <div class="stat-icon pending"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <div>
                        <h6 class="text-muted mb-1 fw-semibold small">Pending</h6>
                        <h3 class="fw-bold mb-0">18</h3>
                        <small class="text-warning"><i class="fa-solid fa-minus"></i> 3 awaiting action</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card delivered">
                    <div class="stat-icon delivered"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <h6 class="text-muted mb-1 fw-semibold small">Delivered</h6>
                        <h3 class="fw-bold mb-0">106</h3>
                        <small class="text-success"><i class="fa-solid fa-arrow-up"></i> 8% this month</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card" style="border-left-color:#3B82F6;">
                    <div class="stat-icon" style="background:#DBEAFE;color:#3B82F6;"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                    <div>
                        <h6 class="text-muted mb-1 fw-semibold small">Total Revenue</h6>
                        <h3 class="fw-bold mb-0">₹ 42.5K</h3>
                        <small class="text-success"><i class="fa-solid fa-arrow-up"></i> 15% growth</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders & Quick Actions -->
        <div class="row g-4 mb-4">
            <!-- Recent Orders -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Recent Orders</h5>
                        <a href="#orders" class="text-danger text-decoration-none fw-semibold small">View All <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold">#ORD-1001</td>
                                    <td>Rahul Sharma</td>
                                    <td class="fw-bold">₹ 450</td>
                                    <td><span class="status-badge status-pending">Pending</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">#ORD-1002</td>
                                    <td>Neha Verma</td>
                                    <td class="fw-bold">₹ 890</td>
                                    <td><span class="status-badge status-packed">Packed</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">#ORD-1003</td>
                                    <td>Amit Patel</td>
                                    <td class="fw-bold">₹ 320</td>
                                    <td><span class="status-badge status-delivered">Delivered</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">#ORD-1004</td>
                                    <td>Priya Singh</td>
                                    <td class="fw-bold">₹ 1,250</td>
                                    <td><span class="status-badge status-pending">Pending</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Product Snapshot -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3">Quick Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="admin-add-product.php" class="btn btn-outline-custom text-start">
                            <i class="fa-solid fa-plus me-2"></i> Add New Product
                        </a>
                        <a href="admin-products.php" class="btn btn-outline-custom text-start">
                            <i class="fa-solid fa-list me-2"></i> View All Products
                        </a>
                        <a href="#orders" class="btn btn-outline-custom text-start">
                            <i class="fa-solid fa-truck me-2"></i> Manage Orders
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Inventory Snapshot</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Products</span>
                        <span class="fw-bold">48</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Low Stock</span>
                        <span class="fw-bold text-warning">4</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Out of Stock</span>
                        <span class="fw-bold text-danger">2</span>
                    </div>
                    <a href="admin-products.php" class="btn btn-danger-custom mt-3">Manage Inventory</a>
                </div>
            </div>
        </div>

        <!-- Orders Management Table (Full) -->
        <div class="card border-0 shadow-sm p-4" id="orders">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">All Orders</h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" style="width:auto;">
                        <option>All Status</option>
                        <option>Pending</option>
                        <option>Packed</option>
                        <option>Delivered</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Name</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">#ORD-1001</td>
                            <td>Rahul Sharma</td>
                            <td class="fw-bold">₹ 450</td>
                            <td><span class="status-badge status-pending">Pending</span></td>
                            <td><button class="btn btn-sm btn-outline-danger">Update Status</button></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">#ORD-1002</td>
                            <td>Neha Verma</td>
                            <td class="fw-bold">₹ 890</td>
                            <td><span class="status-badge status-packed">Packed</span></td>
                            <td><button class="btn btn-sm btn-outline-danger">Update Status</button></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">#ORD-1003</td>
                            <td>Amit Patel</td>
                            <td class="fw-bold">₹ 320</td>
                            <td><span class="status-badge status-delivered">Delivered</span></td>
                            <td><button class="btn btn-sm btn-outline-secondary" disabled>Completed</button></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">#ORD-1004</td>
                            <td>Priya Singh</td>
                            <td class="fw-bold">₹ 1,250</td>
                            <td><span class="status-badge status-pending">Pending</span></td>
                            <td><button class="btn btn-sm btn-outline-danger">Update Status</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <nav class="mt-4">
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#" style="background:var(--primary-red);border-color:var(--primary-red);">1</a></li>
                    <li class="page-item"><a class="page-link" href="#" style="color:var(--primary-red);">2</a></li>
                    <li class="page-item"><a class="page-link" href="#" style="color:var(--primary-red);">Next</a></li>
                </ul>
            </nav>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>