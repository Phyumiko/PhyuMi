 <?php 
include 'connection.php'; 
error_reporting(0);

$category_filter = "All Pizza Collection";
$sql = "SELECT * FROM products";

if (isset($_GET['category']) && $_GET['category'] != '') {
    $cat = $conn->real_escape_string($_GET['category']);
    $sql = "SELECT * FROM products WHERE category = '$cat'";
    $category_filter = $cat;
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | Panel X Ecommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --primary-color: #ff4757; } 
        
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .sidebar-card { border: none; border-radius: 20px; position: sticky; top: 100px; }
        .filter-link { 
            color: #57606f; 
            text-decoration: none; 
            display: block; 
            padding: 12px 15px; 
            border-radius: 12px;
            margin-bottom: 5px;
            transition: 0.3s;
        }
        .filter-link:hover { background: #f1f2f6; color: var(--primary-color); padding-left: 20px; }
        .active-cat { background: #ffeaea; color: var(--primary-color) !important; font-weight: 600; }

        .product-card { 
            border: none; 
            border-radius: 25px; 
            overflow: hidden; 
            transition: all 0.4s ease;
            background: #fff;
        }
        .product-card:hover { transform: translateY(-12px); box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important; }
        
        .img-container { background: #f9f9f9; padding: 15px; border-radius: 25px; margin: 10px; }
        .product-img { height: 200px; object-fit: contain; transition: 0.5s; }
        .product-card:hover .product-img { transform: scale(1.1); }
        
        .btn-add-cart { 
            background: #2f3542; 
            border: none; 
            border-radius: 15px; 
            padding: 12px; 
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-add-cart:hover { background: var(--primary-color); }
        
        .section-header { margin-top: 30px; margin-bottom: 40px; }
    </style>
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container" style="margin-top: 50px; margin-bottom: 100px;"> <div class="row g-4">
        
        <aside class="col-lg-3">
            <div class="bg-white p-4 shadow-sm sidebar-card">
                <h5 class="fw-bold mb-4"><i class="bi bi-funnel me-2"></i>Categories</h5>
                <div class="category-list">
                    <a href="shop.php" class="filter-link <?php echo !isset($_GET['category']) ? 'active-cat' : ''; ?>">
                        <i class="bi bi-grid-fill me-2"></i> All Pizzas
                    </a>
                    <?php
                    $categories = ['Classic', 'Meat Lovers', 'Vegetarian', 'Seafood Special'];
                    foreach($categories as $c) {
                        $active = (isset($_GET['category']) && $_GET['category'] == $c) ? 'active-cat' : '';
                        echo "<a href='shop.php?category=$c' class='filter-link $active'><i class='bi bi-chevron-right me-2 small'></i> $c</a>";
                    }
                    ?>
                </div>

                <div class="mt-5 p-3 rounded-4" style="background: #fff9f9; border: 1px dashed #ff4757;">
                    <p class="small text-muted mb-0 text-center">New flavors coming soon!</p>
                </div>
            </div>
        </aside>
    <div class="col-lg-9">
            <div class="section-header d-flex justify-content-between align-items-end">
                <div>
                    <h2 class="fw-bold mb-1"><?php echo $category_filter; ?></h2>
                    <p class="text-muted mb-0">Discover our delicious hand-crafted pizzas</p>
                </div>
                <span class="badge bg-white text-dark shadow-sm p-2 px-3 rounded-pill">
                    <?php echo ($result) ? $result->num_rows : 0; ?> Items
                </span>
            </div>

            <div class="row g-4">
                <?php 
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) { 
                ?>
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm product-card">
                            <div class="img-container">
                                <img src="images/<?php echo $row['image']; ?>" class="card-img-top product-img" alt="Pizza">
                            </div>
                            <div class="card-body px-4 pb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Freshly Baked</span>
                                    <div class="text-warning small">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                                    </div>
                                </div>
                                <h5 class="card-title fw-bold mb-3"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <h5 class="text-primary fw-bold mb-0"><?php echo number_format($row['price']); ?> <small style="font-size: 0.8rem;">MMK</small></h5>
                                    <a href="cart.php?id=<?php echo $row['id']; ?>" class="btn btn-dark btn-add-cart px-4 shadow-sm">
                                        <i class="bi bi-plus-lg me-2"></i>Add
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php 
                    } 
                } else {
                    echo "<div class='col-12 text-center py-5'><img src='https://cdn-icons-png.flaticon.com/512/2748/2748614.png' width='100' class='mb-3 opacity-50'><br><h5>No pizzas found.</h5></div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>