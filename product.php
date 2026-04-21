 <?php 
include 'connection.php'; 
error_reporting(0);
session_start();

// --- Product အသစ်ထည့်တဲ့ PHP Logic ---
if(isset($_POST['save_product'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image = $_FILES['image']['name'];
    $target = "images/".basename($image);

    $sql = "INSERT INTO products (name, price, category, image) VALUES ('$name', '$price', '$category', '$image')";
    if($conn->query($sql)){
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        header("Location: product.php"); // Page ကို refresh ပြန်လုပ်မယ်
        exit();
    }
}

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management | Panel X</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .table-card { border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: #fff; overflow: hidden; border:none; }
        .prod-img { width: 50px; height: 50px; object-fit: cover; border-radius: 10px; }
        .btn-add { background: #ff4757; color: #fff; border-radius: 12px; padding: 10px 20px; font-weight: 600; border:none; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Product Inventory</h3>
        <button type="button" class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg me-2"></i> Add New Product
        </button>
    </div>

    <div class="table-card p-3">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="images/<?php echo $row['image']; ?>" class="prod-img me-3">
                            <b><?php echo $row['name']; ?></b>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?php echo $row['category']; ?></span></td>
                    <td class="text-primary fw-bold"><?php echo number_format($row['price']); ?> MMK</td>
                    <td class="text-center">
                        <a href="product_update.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="product_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 20px;">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Add New Pizza</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
 </div>
      <form action="product.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label small fw-bold">Name</label>
                <input type="text" name="name" class="form-control rounded-3" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Price (MMK)</label>
                <input type="number" name="price" class="form-control rounded-3" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Category</label>
                <select name="category" class="form-select rounded-3">
                    <option value="Classic">Classic</option>
                    <option value="Meat Lovers">Meat Lovers</option>
                    <option value="Vegetarian">Vegetarian</option>
                    <option value="Seafood Special">Seafood Special</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Pizza Image</label>
                <input type="file" name="image" class="form-control rounded-3" required>
            </div>
        </div>
        <div class="modal-footer border-0">
            <button type="submit" name="save_product" class="btn btn-danger w-100 rounded-3 py-2">Save Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>