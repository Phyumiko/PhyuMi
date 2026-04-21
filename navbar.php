<?php
session_start();
?>

<nav class="navbar navbar-expand-lg fixed-top custom-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href=""index.php>Pizza Hub </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon">Panel-X</span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="product.php">Product</a>
                </li>
            </ul>
            <div class="dropdown">
                <a href="#" class="user-icon-link d-flex align-items-center justify-content-center"
                    id="userDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-person-circle"></i>
                </a>
               <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
    <?php if(isset($_SESSION['user_id'])): ?>
        <li><h6 class="dropdown-header">Welcome, <?php echo $_SESSION['email']; ?></h6></li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item text-danger" href="logout.php">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
        </li>
    <?php else: ?>
        <li><h6 class="dropdown-header">Welcome!</h6></li>
        <li>
            <a class="dropdown-item" href="login.php">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="register.php">
                <i class="bi bi-person-plus me-2"></i>Register
            </a>
        </li>
    <?php endif; ?>
</ul>
            </div>
        </div>
    </div>
</nav>