<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm sản phẩm mới</h1>
    <form action="innii.php" method="post">
        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="product_name" required><br><br>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="number" id="productPrice" name="product_price" required><br><br>

        <button type="submit">Thêm sản phẩm</button>
    </form>

    <div id ="productList">
        <h2>Danh sách sản phẩm</h2>
        <ul>
            <?php

            //Bắt đầu phiên làm việc

            session_start();

            // Kiểm tra xem có dữ liệu sản phẩm trong session hay không
            
            if (isset($_SESSION['products'])) {
                foreach ($_SESSION['products'] as $product) {
                    echo "<li>{$product['name']} - Giá: {$product['price']}</li>";
                }
            } else {
                echo "<li>Chưa có sản phẩm nào.</li>";
            }
            ?>
        </ul>
    </div>
</body>
</html>