<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = array(
        array('id' => 1, 'name' => 'Áo dài thêu họa tiết vtc', 'price' => 122000, 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThbZlA_RXMjWiF8uRKjlVMNg-jSUsI-HBgAreWlpFHMkIKe9R8BE-Wjsg&s=10'),
        array('id' => 2, 'name' => 'Áo dài truyền thống', 'price' => 400000, 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThbZlA_RXMjWiF8uRKjlVMNg-jSUsI-HBgAreWlpFHMkIKe9R8BE-Wjsg&s=10'),
        array('id' => 3, 'name' => 'Áo dài', 'price' => 350000, 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThbZlA_RXMjWiF8uRKjlVMNg-jSUsI-HBgAreWlpFHMkIKe9R8BE-Wjsg&s=10'),
        array('id' => 4, 'name' => 'Áo dài hiện đại', 'price' => 564000, 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThbZlA_RXMjWiF8uRKjlVMNg-jSUsI-HBgAreWlpFHMkIKe9R8BE-Wjsg&s=10')
    );
}

$errors = array();
$message = '';
$editingId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$form = array('name' => '', 'price' => '', 'image' => '');

foreach ($_SESSION['products'] as $product) {
    if ($editingId > 0 && $product['id'] === $editingId) {
        $form = array(
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image']
        );
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $deleteId = (int) ($_POST['id'] ?? 0);
        $_SESSION['products'] = array_values(array_filter(
            $_SESSION['products'],
            function ($product) use ($deleteId) {
                return $product['id'] !== $deleteId;
            }
        ));
        header('Location: SanPham.php');
        exit;
    }

    $form['name'] = trim($_POST['name'] ?? '');
    $form['price'] = trim($_POST['price'] ?? '');
    $form['image'] = trim($_POST['image'] ?? '');

    if ($form['name'] === '') {
        $errors['name'] = 'Vui lòng nhập tên sản phẩm.';
    }
    if ($form['price'] === '' || !is_numeric($form['price']) || (float) $form['price'] < 0) {
        $errors['price'] = 'Giá phải là số không âm.';
    }

    if (count($errors) === 0) {
        if ($action === 'update') {
            $updateId = (int) ($_POST['id'] ?? 0);
            foreach ($_SESSION['products'] as &$product) {
                if ($product['id'] === $updateId) {
                    $product['name'] = $form['name'];
                    $product['price'] = (float) $form['price'];
                    $product['image'] = $form['image'];
                    break;
                }
            }
            unset($product);
            $message = 'Cập nhật sản phẩm thành công.';
            $editingId = 0;
            $form = array('name' => '', 'price' => '', 'image' => '');
        } elseif ($action === 'add') {
            $ids = array_column($_SESSION['products'], 'id');
            $newId = count($ids) ? max($ids) + 1 : 1;
            $_SESSION['products'][] = array(
                'id' => $newId,
                'name' => $form['name'],
                'price' => (float) $form['price'],
                'image' => $form['image']
            );
            $message = 'Thêm sản phẩm thành công.';
            $form = array('name' => '', 'price' => '', 'image' => '');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm bán chạy</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 28px;
            color: #333;
            font-family: Arial, sans-serif;
        }

        h1 {
            margin: 0 0 20px;
            font-size: 24px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .panel {
            max-width: 680px;
            margin-bottom: 24px;
            padding: 18px;
            border: 1px solid #ddd;
            background: #fafafa;
        }

        .panel h2 {
            margin-top: 0;
            font-size: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 180px;
            gap: 12px;
        }

        .form-grid label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: bold;
        }

        .form-grid input {
            width: 100%;
            height: 38px;
            padding: 8px;
            border: 1px solid #bbb;
        }

        .image-field {
            grid-column: 1 / -1;
        }

        .error,
        .message {
            margin: 10px 0;
        }

        .error {
            color: #b91c1c;
        }

        .message {
            color: #166534;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 8px;
        }

        .action-button,
        .submit-button,
        .cancel-button {
            border: 1px solid #bbb;
            background: #fff;
            cursor: pointer;
            text-decoration: none;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 30px;
            box-sizing: border-box;
        }

        .submit-button,
        .cancel-button {
            margin-top: 12px;
            padding: 8px 14px;
        }

        .delete-button {
            color: #b91c1c;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 160px));
            gap: 20px;
        }

        .product {
            padding: 6px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .product-image {
            display: block;
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #fff;
        }

        .product-name {
            min-height: 36px;
            margin: 8px 0 2px;
            font-size: 14px;
        }

        .product-price {
            margin: 0 0 8px;
            font-size: 12px;
        }

        .cart-button {
            width: 30px;
            height: 26px;
            border: 1px solid #d6bd42;
            background: #fff;
            cursor: pointer;
            font-size: 16px;
        }

        @media (max-width: 720px) {
            .products {
                grid-template-columns: repeat(2, minmax(0, 160px));
            }
        }

        @media (max-width: 380px) {
            .products {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <h1>Sản phẩm bán chạy</h1>
    </div>

    <section class="panel">
        <h2><?= $editingId > 0 ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h2>
        <?php if ($message !== ''): ?>
            <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" action="SanPham.php">
            <input type="hidden" name="action" value="<?= $editingId > 0 ? 'update' : 'add' ?>">
            <?php if ($editingId > 0): ?>
                <input type="hidden" name="id" value="<?= $editingId ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div>
                    <label for="name">Tên sản phẩm</label>
                    <input id="name" name="name" type="text" value="<?= htmlspecialchars($form['name'], ENT_QUOTES, 'UTF-8') ?>" required>
                    <?php if (isset($errors['name'])): ?>
                        <p class="error"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="price">Giá (đ)</label>
                    <input id="price" name="price" type="number" min="0" step="1000" value="<?= htmlspecialchars($form['price'], ENT_QUOTES, 'UTF-8') ?>" required>
                    <?php if (isset($errors['price'])): ?>
                        <p class="error"><?= htmlspecialchars($errors['price'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
                <div class="image-field">
                    <label for="image">Đường dẫn hình ảnh</label>
                    <input id="image" name="image" type="text" value="<?= htmlspecialchars($form['image'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <button class="submit-button" type="submit"><?= $editingId > 0 ? 'Cập nhật' : 'Thêm sản phẩm' ?></button>
            <?php if ($editingId > 0): ?>
                <a class="cancel-button" href="SanPham.php">Hủy</a>
            <?php endif; ?>
        </form>
    </section>

    <main class="products">
        <?php foreach ($_SESSION['products'] as $product): ?>
            <article class="product">
                <?php if ($product['image'] !== ''): ?>
                    <img
                        class="product-image"
                        src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                <?php else: ?>
                    <div class="product-image" aria-label="Ô hình ảnh sản phẩm"></div>
                <?php endif; ?>

                <h2 class="product-name">
                    <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                </h2>
                <p class="product-price">
                    <?= number_format($product['price'], 0, '', '') ?>đ
                </p>
                <div class="actions">
                    <a class="action-button" href="SanPham.php?edit=<?= $product['id'] ?>" title="Sửa" aria-label="Sửa sản phẩm">&#9998;</a>
                    <form method="post" action="SanPham.php" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <button class="action-button delete-button" type="submit" title="Xóa" aria-label="Xóa sản phẩm">&#128465;</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>
