<?php
session_start();

if (isset($_SESSION['products'])) {
    $products = $_SESSION['products'];
} else {
    $products = [
        [
            'id' => 1,
            'name' => 'Áo dài thêu hoa tiết vtc',
            'price' => 122000,
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBPzw3tXfSBB4M1CzE24HuNDKhC75EaAxdrh6s-vPkcQ&s=10'
        ],
        [
            'id' => 2,
            'name' => 'Áo dài truyền thống',
            'price' => 400000,
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ87PbD--RGNLFs1Fvqq9ZV4VmI4eekdwz5mkEkZbKaOg&s=10'
        ],
        [
            'id' => 3,
            'name' => 'Áo dài',
            'price' => 350000,
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqqZTIv50gimQFF63OnrgoI3PjFJ-7CLmkhiOjM8Oi0Q&s=10'
        ],
        [
            'id' => 4,
            'name' => 'Áo dài hiện đại',
            'price' => 564000,
            'image' => 'https://images.unsplash.com/photo-1545844896-f206c63d4d83?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'
        ]
    ];
}

$products = array_slice($products, 0, 3);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Sản phẩm</title>
    <style>
        .product-list {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            gap: 20px;
        }

        .product-item {
            flex: 1;
            text-align: left;
        }

        .product-item img {
            width: 100%;
            max-width: 200px;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="product-list">
        <?php foreach ($products as $index => $item) { ?>
            <div class="product-item">
                <?php
                echo "Sản phẩm " . ($index + 1) . ":<br>";
                echo "Tên: " . $item['name'] . "<br>";
                echo "Giá: " . number_format($item['price']) . " VNĐ<br>";
                echo "<img src='" . $item['image'] . "'><br><br>";
                ?>
            </div>
        <?php } ?>
    </div>
</body>

</html>