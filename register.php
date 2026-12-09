<?php
session_start();
include("db.php");

$name = $_POST['customer_name'];
$address = $_POST['address'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$birthday = !empty($_POST['birthday']) ? $_POST['birthday'] : NULL;

$sql = "INSERT INTO customers (customer_name, address, mobile, email, birthday)
        VALUES (?,?,?,?,?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssss", $name, $address, $mobile, $email, $birthday);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['customer_id'] = mysqli_insert_id($conn);
    $_SESSION['customer_name'] = $name;
    $_SESSION['customer_address'] = $address;
    $_SESSION['cart'] = [];
    $_SESSION['wishlist'] = [];

    header("Location: menu.php");
    exit();
} else {
    echo "Registration Failed: " . mysqli_error($conn);
}
?>