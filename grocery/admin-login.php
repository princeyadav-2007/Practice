<?php include 'header.php'; ?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card admin-auth card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="auth-icon admin-icon mx-auto mb-3">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <h3 class="fw-bold">Admin Portal</h3>
                            <p class="text-muted">Restricted access. Please log in.</p>
                        </div>

                        <form action="#" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Admin Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user-tie text-muted"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0" placeholder="admin_username" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                    <input type="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                                </div>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="adminRemember">
                                <label class="form-check-label" for="adminRemember">Keep me logged in</label>
                            </div>
                            <button type="submit" class="btn btn-danger-custom py-3 fs-5 mb-3">
                                <i class="fa-solid fa-shield-halved me-2"></i> Login to Dashboard
                            </button>
                        </form>

                        <div class="text-center">
                            <p class="text-muted mb-2 small">Need admin access?</p>
                            <a href="admin-register.php" class="btn btn-outline-custom btn-sm">
                                <i class="fa-solid fa-user-plus me-2"></i> Request Admin Account
                            </a>
                        </div>
                        <hr class="my-4">
                        <div class="text-center">
                            <small class="text-muted">Not an admin? <a href="login.php" class="text-danger fw-semibold text-decoration-none">Customer Login</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>