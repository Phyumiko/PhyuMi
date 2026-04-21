<?php
error_reporting(0);
session_start();
include('connection.php');

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['email'] = $row['email'];

            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with this email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Panel X Ecommerce</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        
        .auth-card {
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: none;
            background: #fff;
        }

        .btn-login {
            background-color: #ff4757; /* Pizza Theme Red */
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 12px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #e84118;
            color: white;
            transform: translateY(-2px);
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
            background-color: #f1f2f6;
            border: none;
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background-color: #f1f2f6;
            border: none;
        }

        .form-control {
            border-radius: 0 10px 10px 0;
        }
        
        .back-link {
            font-size: 0.9rem;
            color: #6c757d;
            text-decoration: none;
            transition: 0.3s;
        }
        .back-link:hover { color: #ff4757; }
    </style>
</head>

<body>

<?php include("navbar.php"); ?>

<div class="container" style="margin-top: 80px; margin-bottom: 50px;">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="auth-card p-4 p-md-5">
                
                <div class="text-center mb-4">
                    <a href="index.php" class="back-link mb-3 d-inline-block">
                        <i class="bi bi-arrow-left me-2"></i>Back to Home
                    </a>
                    <h2 class="fw-bold text-dark">Welcome Back</h2>
                    <p class="text-muted small">Please enter your details to login</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger py-2 small text-center border-0 rounded-3">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text">
<i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" name="login" class="btn btn-login w-100 shadow-sm">
                        Log In
                    </button>

                    <div class="text-center mt-4">
                        <p class="small text-secondary">
                            Don't have an account? 
                            <a href="register.php" class="fw-bold text-danger text-decoration-none">Create Account</a>
                        </p>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>