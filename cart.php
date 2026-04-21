
<?php
include 'connection.php'; 

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE id = '$product_id'";
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$product_id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }
        
        header("Location: cart.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h3 class="fw-bold mb-4">Your Cart</h3>

        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_bill = 0;
                        foreach ($_SESSION['cart'] as $id => $item): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $total_bill += $subtotal;
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="images/<?php echo $item['image']; ?>" width="50" class="rounded me-3">
                                    <b><?php echo $item['name']; ?></b>
                                </div>
                            </td>
                            <td><?php echo number_format($item['price']); ?> MMK</td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td class="fw-bold"><?php echo number_format($subtotal); ?> MMK</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="text-end mt-3">
                    <h4>Total: <span class="text-danger"><?php echo number_format($total_bill); ?> MMK</span></h4>
                    <a href="shop.php" class="btn btn-danger px-5 py-2 mt-3 rounded-pill shadow-sm fw-bold">Check Out</a>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning py-4 text-center" style="border-radius: 15px;">
                <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                Cart is empty. <a href="shop.php" class="alert-link">Go back to shop</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>