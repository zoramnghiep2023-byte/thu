<?php
session_start();

//Kiểm tra nếu có thông tin sản phẩm được gửi từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Lấy thông tin từ form
    $productName = trim($_POST['product_name'] ?? '');
    $productPrice = $_POST['product_price'] ?? '';

    if ($productName === '' || !is_numeric($productPrice) || (float) $productPrice < 0) {
        header("Location: index.php");
        exit();
    }

    $productPrice = (float) $productPrice;
    // $productImage = $_POST['product_image'];

    // //Thêm sản phẩm vào mảng trong session
    // $newProduct = [
    //     'name' => $productName,
    //     'price' => $productPrice,
    //     // 'image' => $productImage
    // ];

    //Lưu sản phẩm vào session
    if (!isset($_SESSION['products'])) {
        $_SESSION['products'] = [];
    }

    // Thêm sản phẩm mới vào mảng session
    array_push($_SESSION['products'], [
        'id' => count($_SESSION['products']) + 1,
        'name' => $productName,
        'price' => $productPrice,
        // 'image' => $productImage
    ]);

    //Chuyển hướng về trang danh sách sản phẩm
    header("Location: index.php");
    exit();
}
