<?php
session_start();
require './db.php';
$error = "";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username = trim($_POST['username'] ?? '');
    $mobile = trim($_POST['tel'] ?? '');
    $email = strtolower($_POST['email']??'');
    $pass = $_POST['password']??'';
    $confirm_pass = $_POST['confirm']??'';
    $term = isset($_POST['term']);

    if(
        empty($username)||
        empty($mobile)||
        empty($email)||
        empty($pass)||
        empty($confirm_pass)||
        empty($term)
    ){
        $error="All fields are required";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $error = "Enter Validate Email ";
    }
    elseif (!preg_match('/^\+?[0-9]{10,15}$/', str_replace([' ', '-'], '', $mobile))) {
        $error = "Please enter a valid mobile number.";
    }
    elseif(strlen($pass)<8){
        $error = "Password must be at least 8 Characters";
    }
    elseif($confirm_pass !== $pass){
        $error = "Confirm password must be match with password";

    }
    elseif (!$term) {
        $error = "Please accept Terms & Conditions.";
    }
    else{
    $check = $conn->prepare(
        "SELECT id FROM users WHERE email = ? "
    );
    $check->bind_param("s",$email);
    $check->execute();
    $result = $check->get_result();
        if($result->num_rows>0){
            $error = "Email address already Registered ";
        }else{
            $hashpass = password_hash($pass,PASSWORD_DEFAULT);
            $stmt = $conn->prepare(
    "INSERT INTO users
    (user_name, mobile_no, email, password)
    VALUES (?, ?, ?, ?)"
);
            $stmt->bind_param("ssss",$username,$mobile,$email,$hashpass);
            if($stmt->execute()){
                $stmt->close();
                $check->close();
                header("location: login.php?registered=1");
                exit();
            }else{
                $error = "Registered failed Try again. "; 
            }
            $stmt->close();
        }
        $check->close();
    }

}
?>
<?php include 'header.php'; ?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="auth-card card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="auth-icon bg-danger bg-opacity-10 text-danger mx-auto mb-3">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                            <h3 class="fw-bold">Create an Account</h3>
                            <p class="text-muted">Join FreshCart and start shopping</p>
                        </div>

                        <form action="#" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="username" class="form-control" placeholder="John Doe" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Mobile Number</label>
                                    <input type="tel" name="tel" class="form-control" placeholder="+91 98765 43210" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="you@example.com" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                        <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                        <input type="password" name="confirm" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="term" id="terms" required>
                                        <label class="form-check-label small" for="terms">
                                            I agree to the <a href="#" class="text-danger text-decoration-none">Terms & Conditions</a> and <a href="#" class="text-danger text-decoration-none">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-danger-custom py-3 fs-5 mt-4 mb-3">
                                <i class="fa-solid fa-user-plus me-2"></i> Register Now
                            </button>
                        </form>

                        <div class="text-center">
                            <p class="text-muted mb-2">Already have an account?</p>
                            <a href="login.php" class="btn btn-outline-custom w-100">
                                <i class="fa-solid fa-right-to-bracket me-2"></i> Sign In Instead
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

