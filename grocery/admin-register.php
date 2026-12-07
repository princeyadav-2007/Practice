<?php include 'header.php'; ?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="auth-card admin-auth card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="auth-icon admin-icon mx-auto mb-3">
                                <i class="fa-solid fa-user-tie"></i>
                            </div>
                            <h3 class="fw-bold">Create Admin Account</h3>
                            <p class="text-muted">Register a new store administrator</p>
                        </div>

                        <form action="#" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" placeholder="Admin Name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" placeholder="admin_username" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                                        <input type="email" class="form-control border-start-0 ps-0" placeholder="admin@freshcart.com" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Secure Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                        <input type="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                                    </div>
                                    <small class="text-muted">Minimum 8 characters</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                        <input type="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Admin Access Key</label>
                                    <input type="text" class="form-control" placeholder="Enter secret admin code" required>
                                    <small class="text-muted">Contact the store owner to get this key.</small>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-danger-custom py-3 fs-5 mt-4 mb-3">
                                <i class="fa-solid fa-user-shield me-2"></i> Register as Admin
                            </button>
                        </form>

                        <div class="text-center">
                            <p class="text-muted mb-2 small">Already have an admin account?</p>
                            <a href="admin-login.php" class="btn btn-outline-custom btn-sm w-100">
                                <i class="fa-solid fa-right-to-bracket me-2"></i> Admin Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>