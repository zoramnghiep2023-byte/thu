<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = array();
}

$errors = array();
$values = array(
    'id' => '',
    'name' => '',
    'image' => '',
    'price' => ''
);
$success = $_SESSION['product_success'] ?? '';
unset($_SESSION['product_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        if (isset($_POST[$key]) && is_string($_POST[$key])) {
            $values[$key] = trim($_POST[$key]);
        }
    }

    foreach (array('id', 'name', 'image', 'price') as $field) {
        if ($values[$field] === '') {
            $errors[$field] = 'Vui lòng nhập thông tin này.';
        }
    }

    if ($values['price'] !== '') {
        if (!is_numeric($values['price']) || !is_finite((float) $values['price']) || (float) $values['price'] < 0) {
            $errors['price'] = 'Giá phải là số không âm.';
        }
    }

    foreach ($_SESSION['products'] as $product) {
        if ($product['id'] === $values['id']) {
            $errors['id'] = 'ID sản phẩm đã tồn tại.';
            break;
        }
    }

    if (count($errors) === 0) {
        $_SESSION['products'][] = array(
            'id' => $values['id'],
            'name' => $values['name'],
            'image' => $values['image'],
            'price' => (float) $values['price']
        );
        $_SESSION['product_success'] = 'Đã thêm sản phẩm thành công.';
        header('Location: L2.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 16px;
            background: #f1f5f9;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 760px;
            margin: 0 auto;
        }

        .panel {
            padding: 24px;
            margin-bottom: 24px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        h1, h2 {
            margin-top: 0;
        }

        label {
            display: block;
            margin: 14px 0 6px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 16px;
        }

        .error {
            margin: 5px 0 0;
            color: #dc2626;
            font-size: 14px;
        }

        .success {
            padding: 10px;
            margin-bottom: 16px;
            color: #166534;
            background: #dcfce7;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            padding: 11px 18px;
            border: 0;
            border-radius: 5px;
            background: #2563eb;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 16px;
        }

        .product {
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
        }

        .product img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .product p {
            margin: 7px 0;
            overflow-wrap: anywhere;
        }
    </style>
</head>
<body>
    <main class="container">
        <section class="panel">
            <h1>Thêm sản phẩm</h1>

            <?php if ($success !== ''): ?>
                <p class="success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="post" action="L2.php">
                <label for="id">ID:</label>
                <input
                    type="text"
                    id="id"
                    name="id"
                    value="<?= htmlspecialchars($values['id'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
                <?php if (isset($errors['id'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['id'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <label for="name">Name:</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= htmlspecialchars($values['name'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
                <?php if (isset($errors['name'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <label for="image">Image (đường dẫn hình ảnh):</label>
                <input
                    type="text"
                    id="image"
                    name="image"
                    value="<?= htmlspecialchars($values['image'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
                <?php if (isset($errors['image'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['image'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <label for="price">Price:</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    min="0"
                    step="0.01"
                    value="<?= htmlspecialchars($values['price'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
                <?php if (isset($errors['price'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['price'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <button type="submit">Thêm sản phẩm</button>
            </form>
        </section>

        <section class="panel">
            <h2>Sản phẩm đã thêm</h2>
            <?php if (count($_SESSION['products']) === 0): ?>
                <p>Chưa có sản phẩm nào.</p>
            <?php else: ?>
                <div class="product-list">
                    <?php foreach ($_SESSION['products'] as $product): ?>
                        <article class="product">
                            <img
                                src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <p><strong>ID:</strong> <?= htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Name:</strong> <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Price:</strong> <?= number_format($product['price'], 0, ',', '.') ?>đ</p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
