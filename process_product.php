<?php
include('connection.php');

if (isset($_POST['update_btn'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    if (!empty($_FILES['image']['name'])) {

        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/".$image);

        $sql = "UPDATE products SET 
                name='$name',
                price='$price',
                description='$description',
                image='$image'
                WHERE id='$id'";

    } else {

        $sql = "UPDATE products SET 
                name='$name',
                price='$price',
                description='$description'
                WHERE id='$id'";
    }

    if ($conn->query($sql)) {
        echo "<script>alert('Update Successful!'); window.location='shop.php';</script>";
        exit();
    } else {
        echo "Database Error: " . $conn->error;
    }

} else {
    header("Location: shop.php");
}
?>